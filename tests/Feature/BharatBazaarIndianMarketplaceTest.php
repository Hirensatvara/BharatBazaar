<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\VendorOrder;
use App\Models\VendorProfile;
use Tests\TestCase;

class BharatBazaarIndianMarketplaceTest extends TestCase
{
    public function test_indian_artisan_and_tech_vendors_seeded(): void
    {
        $jaipur = VendorProfile::where('slug', 'jaipur-handloom-crafts')->first();
        $this->assertNotNull($jaipur);
        $this->assertStringContainsString('Johari Bazaar', $jaipur->address);

        $kerala = VendorProfile::where('slug', 'kerala-spice-route')->first();
        $this->assertNotNull($kerala);
        $this->assertStringContainsString('Kochi', $kerala->address);

        $deccan = VendorProfile::where('slug', 'deccan-tech-innovations')->first();
        $this->assertNotNull($deccan);
        $this->assertStringContainsString('Bengaluru', $deccan->address);

        $vedic = VendorProfile::where('slug', 'vedic-naturals-wellness')->first();
        $this->assertNotNull($vedic);
        $this->assertStringContainsString('Pune', $vedic->address);
    }

    public function test_inr_currency_and_pan_india_shipping_on_cart(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response = $this->get('/cart');
        $response->assertStatus(200);
        $response->assertSee('₹');
    }

    public function test_upi_checkout_with_split_orders_and_gst(): void
    {
        $customer = User::where('email', 'customer@bharatbazaar.com')->first();
        $this->actingAs($customer);

        // Fetch products from Jaipur and Deccan
        $jaipur = VendorProfile::where('slug', 'jaipur-handloom-crafts')->first();
        $deccan = VendorProfile::where('slug', 'deccan-tech-innovations')->first();

        $pJaipur = Product::where('vendor_id', $jaipur->id)->first();
        $pDeccan = Product::where('vendor_id', $deccan->id)->first();

        $this->post('/cart/add', ['product_id' => $pJaipur->id, 'quantity' => 1]);
        $this->post('/cart/add', ['product_id' => $pDeccan->id, 'quantity' => 1]);

        $checkoutResponse = $this->post('/checkout/process', [
            'customer_name' => 'Amitabh Patel',
            'customer_email' => 'amitabh.patel@example.com',
            'customer_phone' => '+91 99887 76655',
            'shipping_address' => 'A-12, Sector 62',
            'city' => 'Noida',
            'postal_code' => '201309',
            'payment_method' => 'upi',
            'notes' => 'Please deliver before 6 PM',
        ]);

        $checkoutResponse->assertRedirect();

        // Verify Order
        $order = Order::where('customer_email', 'amitabh.patel@example.com')->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals('upi', $order->payment_method);
        $this->assertEquals('paid', $order->payment_status);

        // Verify vendor split orders
        $vendorOrders = VendorOrder::where('order_id', $order->id)->get();
        $this->assertCount(2, $vendorOrders);

        // Verify GST was computed
        $this->assertGreaterThan(0, $order->tax_amount);
    }
}
