<?php

namespace Tests\Unit;

use App\Services\CartImport\SheinSearchApi;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SheinSearchApiTest extends TestCase
{
    public function test_explicit_usd_price_is_used(): void
    {
        config(['services.cart_import.searchapi.enabled' => true, 'services.cart_import.searchapi.key' => 'test']);
        Http::fake(['www.searchapi.io/*' => Http::response(['product' => [
            'product_id' => '33704388', 'title' => 'Jeans', 'extracted_price_usd' => 21.49,
        ]])]);
        $item = app(SheinSearchApi::class)->item('https://www.shein.com/jeans-p-33704388.html');
        $this->assertSame(21.49, $item['unit_price_original']);
        $this->assertSame('USD', $item['currency']);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer test') && $request['product_id'] === '33704388');
    }

    public function test_missing_usd_price_is_not_substituted(): void
    {
        config(['services.cart_import.searchapi.enabled' => true, 'services.cart_import.searchapi.key' => 'test']);
        Http::fake(['www.searchapi.io/*' => Http::response(['product' => [
            'product_id' => '33704388', 'title' => 'Jeans', 'extracted_price' => 80,
        ]])]);
        $this->assertNull(app(SheinSearchApi::class)->item('https://www.shein.com/jeans-p-33704388.html'));
    }

    public function test_shared_link_is_not_sent_to_product_api(): void
    {
        config(['services.cart_import.searchapi.enabled' => true, 'services.cart_import.searchapi.key' => 'test']);
        Http::fake();
        $this->assertNull(app(SheinSearchApi::class)->item('https://onelink.shein.com/61/example'));
        Http::assertNothingSent();
    }
}
