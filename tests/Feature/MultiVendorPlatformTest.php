<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\VendorOrder;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiVendorPlatformTest extends TestCase
{
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('BharatBazaar');
        $response->assertSee('Discover Quality From');
    }

    public function test_product_catalog_and_filter_loads(): void
    {
        $response = $this->get('/products');
        $response->assertStatus(200);
        $response->assertSee('Marketplace Products');
    }

    public function test_product_detail_page_loads(): void
    {
        $product = Product::active()->first();
        $this->assertNotNull($product);

        $response = $this->get('/product/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee('Sold & Shipped By', false);
    }

    public function test_vendor_public_storefront_loads(): void
    {
        $vendor = VendorProfile::where('status', 'approved')->first();
        $this->assertNotNull($vendor);

        $response = $this->get('/shop/' . $vendor->slug);
        $response->assertStatus(200);
        $response->assertSee($vendor->store_name);
        $response->assertSee('Verified Merchant');
    }

    public function test_multi_vendor_cart_and_order_splitting(): void
    {
        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer);

        // Fetch products from two different vendors
        $products = Product::active()->get()->groupBy('vendor_id');
        $this->assertGreaterThanOrEqual(2, $products->count(), 'At least 2 vendors required');

        $prod1 = $products->values()[0]->first();
        $prod2 = $products->values()[1]->first();

        // Add both to cart
        $this->post('/cart/add', ['product_id' => $prod1->id, 'quantity' => 1]);
        $this->post('/cart/add', ['product_id' => $prod2->id, 'quantity' => 2]);

        // Verify cart page
        $response = $this->get('/cart');
        $response->assertStatus(200);
        $response->assertSee($prod1->name);
        $response->assertSee($prod2->name);

        // Process Checkout
        $checkoutResponse = $this->post('/checkout/process', [
            'customer_name' => 'Sarah Test Customer',
            'customer_email' => 'sarah.test@example.com',
            'customer_phone' => '+1 (555) 321-4567',
            'shipping_address' => '742 Evergreen Terrace',
            'city' => 'Springfield',
            'postal_code' => '97477',
            'payment_method' => 'cod',
            'notes' => 'Handle with care',
        ]);

        $checkoutResponse->assertRedirect();

        // Verify Order creation in database
        $order = Order::where('customer_email', 'sarah.test@example.com')->latest()->first();
        $this->assertNotNull($order);

        // Verify order was split into 2 vendor sub-orders
        $vendorOrders = VendorOrder::where('order_id', $order->id)->get();
        $this->assertCount(2, $vendorOrders);

        // Verify commission was calculated
        foreach ($vendorOrders as $vo) {
            $this->assertGreaterThan(0, $vo->commission_amount);
            $this->assertGreaterThan(0, $vo->vendor_earnings);
            $this->assertEquals($vo->subtotal - $vo->commission_amount, $vo->vendor_earnings);
        }
    }

    public function test_vendor_can_access_portal_and_update_status(): void
    {
        $vendorUser = User::where('role', 'vendor')->first();
        $this->actingAs($vendorUser);

        // Vendor Dashboard
        $response = $this->get('/vendor');
        $response->assertStatus(200);
        $response->assertSee('Seller Center');

        // Vendor sub-order status update
        $vendorProfile = $vendorUser->vendorProfile;
        $vendorOrder = VendorOrder::where('vendor_id', $vendorProfile->id)->first();

        if ($vendorOrder) {
            $updateResponse = $this->post("/vendor/orders/{$vendorOrder->id}/status", [
                'status' => 'shipped',
                'shipping_carrier' => 'DHL Express',
                'tracking_number' => 'DHL-TEST-12345',
            ]);

            $updateResponse->assertRedirect();
            $vendorOrder->refresh();
            $this->assertEquals('shipped', $vendorOrder->status);
            $this->assertEquals('DHL-TEST-12345', $vendorOrder->tracking_number);
        }
    }

    public function test_admin_can_access_dashboard_and_vendor_oversight(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Platform Management Dashboard');

        $vendorsResponse = $this->get('/admin/vendors');
        $vendorsResponse->assertStatus(200);
        $vendorsResponse->assertSee('Marketplace Vendors');
    }
}
