<?php

namespace App\Services\CartImport;

use Illuminate\Support\Facades\Http;

final class SheinSearchApi
{
    public function enabled(): bool
    {
        return (bool) config('services.cart_import.searchapi.enabled')
            && filled(config('services.cart_import.searchapi.key'));
    }

    public function product(string $url): ?array
    {
        if (! $this->enabled()) {
            return null;
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host !== 'shein.com' && ! str_ends_with($host, '.shein.com')) {
            return null;
        }
        if (! preg_match('/-p-(\d+)\.html$/i', (string) parse_url($url, PHP_URL_PATH), $match)) {
            return null;
        }
        $id = $match[1];
        try {
            $response = Http::withToken((string) config('services.cart_import.searchapi.key'))
                ->acceptJson()->connectTimeout(3)->timeout(8)
                ->get('https://www.searchapi.io/api/v1/search', [
                    'engine' => 'shein_product',
                    'product_id' => $id,
                    'shein_domain' => config('services.cart_import.searchapi.domain', 'us.shein.com'),
                    'currency' => 'USD',
                ]);
            if (! $response->successful()) {
                return null;
            }
            $product = $response->json('product');
            if (! is_array($product) || (string) ($product['product_id'] ?? '') !== $id) {
                return null;
            }
            return $product;
        } catch (\Throwable) {
            // Do not log request credentials or raw provider responses.
            return null;
        }
    }

    public function item(string $url): ?array
    {
        $product = $this->product($url);
        $price = $product['extracted_price_usd'] ?? null;
        if (! is_numeric($price) || ! is_finite((float) $price) || (float) $price <= 0
            || blank($product['title'] ?? null) || ($product['is_in_stock'] ?? null) === false) {
            return null;
        }

        return [
            'external_id' => (string) $product['product_id'],
            'name' => (string) $product['title'],
            'product_url' => SheinProductUrl::canonicalize($url),
            'image_url' => (string) ($product['main_image'] ?? ''),
            'variant' => '',
            'color' => (string) data_get($product, 'main_sale_attribute.value', ''),
            'size' => '',
            'quantity' => 1,
            'unit_price_original' => (float) $price,
            'currency' => 'USD',
        ];
    }
}
