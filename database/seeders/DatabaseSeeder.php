<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\VendorOrder;
use App\Models\VendorProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Super Admin
        $admin = User::create([
            'name' => 'BharatBazaar Super Admin',
            'email' => 'admin@bharatbazaar.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+91 98765 43210',
            'address' => 'Connaught Place, Central Delhi, New Delhi, Delhi 110001',
            'status' => 'active',
        ]);

        // 2. Create Customer
        $customer = User::create([
            'name' => 'Priya Sharma',
            'email' => 'customer@bharatbazaar.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '+91 98234 56789',
            'address' => 'Flat 402, Shivalik Residency, Baner, Pune, Maharashtra 411045',
            'status' => 'active',
        ]);

        // 3. Create Categories
        $handicrafts = Category::create([
            'name' => 'Handicrafts & Decor',
            'slug' => 'handicrafts-decor',
            'icon' => 'palette',
            'description' => 'Authentic Jaipuri textiles, brass idols, marble crafts, and heritage Indian decor.',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $spices = Category::create([
            'name' => 'Spices & Organic Pantry',
            'slug' => 'spices-organic-pantry',
            'icon' => 'seedling',
            'description' => 'Single-origin spices from Kerala, Kashmiri saffron, organic cold-pressed oils, and farm honey.',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $electronics = Category::create([
            'name' => 'Tech & Smart Gadgets',
            'slug' => 'tech-smart-gadgets',
            'icon' => 'laptop',
            'description' => 'Noise cancelling headphones, mechanical keyboards, chargers, and studio desk accessories.',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $wellness = Category::create([
            'name' => 'Ayurveda & Wellness',
            'slug' => 'ayurveda-wellness',
            'icon' => 'spa',
            'description' => 'Authentic herbal extracts, Kumkumadi oil, Chyawanprash, and natural skincare.',
            'is_featured' => true,
            'status' => 'active',
        ]);

        // 4. Create Vendor 1: Jaipur Handloom & Crafts
        $userVendor1 = User::create([
            'name' => 'Rajesh Verma',
            'email' => 'jaipur@bharatbazaar.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'phone' => '+91 98111 22334',
            'address' => 'Johari Bazaar, Pink City, Jaipur, Rajasthan 302003',
            'status' => 'active',
        ]);

        $vendor1 = VendorProfile::create([
            'user_id' => $userVendor1->id,
            'store_name' => 'Jaipur Handloom & Crafts',
            'slug' => 'jaipur-handloom-crafts',
            'description' => 'Award-winning master artisans bringing traditional Sanganeri hand-block prints, pure cotton Jaipuri razai, and handcrafted blue pottery directly to your doorstep.',
            'phone' => '+91 98111 22334',
            'address' => 'Johari Bazaar, Pink City, Jaipur, Rajasthan 302003',
            'logo' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=300&auto=format&fit=crop&q=80',
            'banner' => 'https://images.unsplash.com/photo-1598387993441-a364f854c3e1?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 10.00,
            'balance' => 14500.00,
            'status' => 'approved',
        ]);

        // 5. Create Vendor 2: Kerala Spice Route Organics
        $userVendor2 = User::create([
            'name' => 'Ananya Menon',
            'email' => 'kerala@bharatbazaar.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'phone' => '+91 94471 88990',
            'address' => 'Spice Market Road, Mattancherry, Kochi, Kerala 682002',
            'status' => 'active',
        ]);

        $vendor2 = VendorProfile::create([
            'user_id' => $userVendor2->id,
            'store_name' => 'Kerala Spice Route Organics',
            'slug' => 'kerala-spice-route',
            'description' => 'Direct from the lush Western Ghats plantations: unadulterated Tellicherry black pepper, organic green cardamom, sun-dried cinnamon, and virgin coconut oil.',
            'phone' => '+91 94471 88990',
            'address' => 'Spice Market Road, Mattancherry, Kochi, Kerala 682002',
            'logo' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=300&auto=format&fit=crop&q=80',
            'banner' => 'https://images.unsplash.com/photo-1509358271058-acd22cc93898?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 8.00,
            'balance' => 9800.00,
            'status' => 'approved',
        ]);

        // 6. Create Vendor 3: Deccan Tech Innovations
        $userVendor3 = User::create([
            'name' => 'Vikram Rao',
            'email' => 'deccan@bharatbazaar.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'phone' => '+91 98450 11223',
            'address' => 'Indiranagar 100ft Road, Bengaluru, Karnataka 560038',
            'status' => 'active',
        ]);

        $vendor3 = VendorProfile::create([
            'user_id' => $userVendor3->id,
            'store_name' => 'Deccan Tech Innovations',
            'slug' => 'deccan-tech-innovations',
            'description' => 'Bengaluru engineered high-fidelity wireless audio gear, ergonomic aluminum workstation accessories, and custom mechanical keyboards built for modern professionals.',
            'phone' => '+91 98450 11223',
            'address' => 'Indiranagar 100ft Road, Bengaluru, Karnataka 560038',
            'logo' => 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?w=300&auto=format&fit=crop&q=80',
            'banner' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 12.00,
            'balance' => 28400.00,
            'status' => 'approved',
        ]);

        // 7. Create Vendor 4: Vedic Naturals & Wellness
        $userVendor4 = User::create([
            'name' => 'Meera Joshi',
            'email' => 'vedic@bharatbazaar.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
            'phone' => '+91 98200 44556',
            'address' => 'Laxmi Road, Swargate, Pune, Maharashtra 411030',
            'status' => 'active',
        ]);

        $vendor4 = VendorProfile::create([
            'user_id' => $userVendor4->id,
            'store_name' => 'Vedic Naturals & Wellness',
            'slug' => 'vedic-naturals-wellness',
            'description' => 'Time-tested Ayurvedic formulations prepared strictly according to Charaka Samhita guidelines. Chemical-free, GMP certified, and 100% cruelty-free natural care.',
            'phone' => '+91 98200 44556',
            'address' => 'Laxmi Road, Swargate, Pune, Maharashtra 411030',
            'logo' => 'https://images.unsplash.com/photo-1608248597359-20f590ff39ef?w=300&auto=format&fit=crop&q=80',
            'banner' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 9.00,
            'balance' => 11200.00,
            'status' => 'approved',
        ]);

        // 8. Seed Products for Vendor 1 (Jaipur Crafts)
        $p1 = Product::create([
            'vendor_id' => $vendor1->id,
            'category_id' => $handicrafts->id,
            'name' => 'Royal Jaipuri Pure Cotton Hand-Block Print Double Bed Razai (Quilt)',
            'slug' => 'royal-jaipuri-hand-block-print-cotton-razai',
            'sku' => 'JPR-RZ-01',
            'price' => 1899.00,
            'compare_price' => 2499.00,
            'stock' => 40,
            'short_description' => '100% fine mulmul cotton shell hand-quilted with pure organic carded cotton for featherlight winter warmth.',
            'description' => "Experience the legendary comfort of authentic royal Jaipuri quilts.\n\nHand-printed by master craftsmen using natural vegetable dyes in the historic workshops of Sanganer. Each quilt undergoes over 12,000 delicate hand-stitches (tagai) by rural women artisans, ensuring lifelong plushness.\n\nHighlights:\n- Dimensions: 90 x 108 inches (King Double)\n- Outer: 100% Superfine Mulmul Cotton\n- Filling: 100% Pure Carded Cotton (1.8 kg net weight)\n- Reversible dual floral Sanganeri motifs\n- Hypoallergenic and breathable for all seasons",
            'featured_image' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $p2 = Product::create([
            'vendor_id' => $vendor1->id,
            'category_id' => $handicrafts->id,
            'name' => 'Handmade Blue Pottery Floral Decorative Vase (10 Inch)',
            'slug' => 'handmade-blue-pottery-floral-decorative-vase',
            'sku' => 'JPR-POT-02',
            'price' => 1249.00,
            'compare_price' => 1699.00,
            'stock' => 25,
            'short_description' => 'Traditional Egyptian-heritage Jaipur blue pottery crafted without clay, featuring hand-painted cobalt floral motifs.',
            'description' => 'Made from quartz stone powder, powdered glass, and Multani Mitti, this striking 10-inch vase is individually hand-painted with Persian motifs and fired at low temperature.',
            'featured_image' => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $p3 = Product::create([
            'vendor_id' => $vendor1->id,
            'category_id' => $handicrafts->id,
            'name' => 'Solid Brass Nataraja Shiva Sculptural Figurine (12 Inch)',
            'slug' => 'solid-brass-nataraja-shiva-sculptural-figurine',
            'sku' => 'JPR-BRS-03',
            'price' => 3499.00,
            'compare_price' => 4200.00,
            'stock' => 15,
            'short_description' => 'Lost-wax cast solid brass Nataraja depicting the cosmic dance of Lord Shiva with antique dual-tone patina finish.',
            'description' => 'Handcrafted using ancient Dhokra and lost-wax brass casting methods. Hand-polished to an antique golden hue that retains its luster for decades.',
            'featured_image' => 'https://images.unsplash.com/photo-1608755728617-aefab37d45f6?w=800&auto=format&fit=crop&q=80',
            'is_featured' => false,
            'status' => 'active',
        ]);

        // 9. Seed Products for Vendor 2 (Kerala Spice Route)
        $p4 = Product::create([
            'vendor_id' => $vendor2->id,
            'category_id' => $spices->id,
            'name' => 'Single-Estate Tellicherry Extra-Bold Black Pepper (TGSEB 500g)',
            'slug' => 'single-estate-tellicherry-extra-bold-black-pepper-500g',
            'sku' => 'KRL-PEP-01',
            'price' => 599.00,
            'compare_price' => 749.00,
            'stock' => 85,
            'short_description' => 'Grade TGSEB (Tellicherry Garbled Special Extra Bold) berries picked at peak ripeness from high-altitude Wayanad estates.',
            'description' => 'World-renowned for its citrusy fragrance, sharp robust heat, and unusually large 4.75mm berry caliber. Sun-dried and nitrogen-flushed for peak freshness.',
            'featured_image' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $p5 = Product::create([
            'vendor_id' => $vendor2->id,
            'category_id' => $spices->id,
            'name' => 'Pure Kashmiri Mongra Saffron (Grade A1 Natural Stigmas 2 Grams)',
            'slug' => 'pure-kashmiri-mongra-saffron-2g',
            'sku' => 'KRL-SAF-02',
            'price' => 899.00,
            'compare_price' => 1099.00,
            'stock' => 50,
            'short_description' => 'Deep crimson all-red flower stigmas harvested from Pampore valley with highest crocin concentration for royal aroma.',
            'description' => 'Certified Grade A1 Mongra saffron. Perfect for gourmet Biryanis, festive sweets (Kheer, Rasmalai), and daily wellness turmeric lattes.',
            'featured_image' => 'https://images.unsplash.com/photo-1509358271058-acd22cc93898?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $p6 = Product::create([
            'vendor_id' => $vendor2->id,
            'category_id' => $spices->id,
            'name' => 'Cold-Pressed Virgin Coconut Oil 100% Edible & Raw (1 Litre Glass Jar)',
            'slug' => 'cold-pressed-virgin-coconut-oil-1l',
            'sku' => 'KRL-COCO-03',
            'price' => 649.00,
            'compare_price' => 799.00,
            'stock' => 60,
            'short_description' => 'Extracted without heat from fresh Kerala coconut milk within 48 hours of harvest. Rich in Lauric Acid.',
            'description' => 'Unrefined, unbleached, and non-deodorized. Excellent for Ayurvedic cooking, oil pulling, and holistic hair nourish treatments.',
            'featured_image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=800&auto=format&fit=crop&q=80',
            'is_featured' => false,
            'status' => 'active',
        ]);

        // 10. Seed Products for Vendor 3 (Deccan Tech)
        $p7 = Product::create([
            'vendor_id' => $vendor3->id,
            'category_id' => $electronics->id,
            'name' => 'SonicPro Wireless Hybrid ANC Headphones (40h Battery)',
            'slug' => 'sonicpro-wireless-hybrid-anc-headphones',
            'sku' => 'DEC-HP-01',
            'price' => 4999.00,
            'compare_price' => 6999.00,
            'stock' => 35,
            'short_description' => 'Custom 40mm Titanium drivers with -38dB active noise cancellation, Bluetooth 5.3, and ultra-fast Type-C charging.',
            'description' => "Engineered for Indian city commutes and remote creators.\n\nEquipped with dual environmental noise cancellation (ENC) microphones for crisp calling during traffic or crowded metro rides. Plush breathable protein leather cushions provide zero-fatigue listening.\n\nKey Specs:\n- Hybrid Active Noise Cancellation up to -38dB\n- 40 Hours total playback (30h with ANC on)\n- 10 min charge delivers 4 hours music\n- Foldable design with protective ballistic nylon carry case included",
            'featured_image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $p8 = Product::create([
            'vendor_id' => $vendor3->id,
            'category_id' => $electronics->id,
            'name' => 'Deccan Apex Mechanical Hot-Swap Keyboard (Per-Key RGB)',
            'slug' => 'deccan-apex-mechanical-keyboard',
            'sku' => 'DEC-KB-02',
            'price' => 3799.00,
            'compare_price' => 4500.00,
            'stock' => 28,
            'short_description' => 'Compact 75% layout, pre-lubed Gateron Yellow linear switches, sound dampening silicone, and aluminum top frame.',
            'description' => 'Precision typing instrument featuring 5-pin hot-swap socket, doubleshot PBT keycaps with Mac & Windows legends, and wireless 2.4GHz + Bluetooth.',
            'featured_image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $p9 = Product::create([
            'vendor_id' => $vendor3->id,
            'category_id' => $electronics->id,
            'name' => 'UltraSlim 4K Magnetic Privacy Webcam with AI Framing',
            'slug' => 'ultraslim-4k-magnetic-webcam-ai-framing',
            'sku' => 'DEC-CAM-03',
            'price' => 2999.00,
            'compare_price' => 3499.00,
            'stock' => 42,
            'short_description' => 'Sony Starvis low-light sensor, dual noise-cancelling stereo microphones, and physical privacy shutter.',
            'description' => 'Professional conference video clarity at 4K 30fps / 1080p 60fps with magnetic swivel monitor mount and tripod screw attachment.',
            'featured_image' => 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=800&auto=format&fit=crop&q=80',
            'is_featured' => false,
            'status' => 'active',
        ]);

        // 11. Seed Products for Vendor 4 (Vedic Wellness)
        $p10 = Product::create([
            'vendor_id' => $vendor4->id,
            'category_id' => $wellness->id,
            'name' => 'Authentic Kumkumadi Miraculous Beauty Ayurvedic Tailam (30ml)',
            'slug' => 'authentic-kumkumadi-ayurvedic-tailam-30ml',
            'sku' => 'VED-KUM-01',
            'price' => 1199.00,
            'compare_price' => 1499.00,
            'stock' => 65,
            'short_description' => 'Infused with 26 Ayurvedic herbs, pure Kashmiri Saffron, Sandalwood, and goat milk for luminous skin rejuvenation.',
            'description' => 'Formulated per classical Ayurvedic Ashtanga Hridaya shloka. Brightens uneven skin tone, reduces pigmentation spots, and deeply hydrates tired skin cells overnight.',
            'featured_image' => 'https://images.unsplash.com/photo-1608248597359-20f590ff39ef?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        $p11 = Product::create([
            'vendor_id' => $vendor4->id,
            'category_id' => $wellness->id,
            'name' => 'Organic Himalayan Shilajit Resin with 75%+ Fulvic Acid (20g)',
            'slug' => 'organic-himalayan-shilajit-resin-20g',
            'sku' => 'VED-SHIL-02',
            'price' => 999.00,
            'compare_price' => 1299.00,
            'stock' => 40,
            'short_description' => 'Gold-grade purified black bitumen resin gathered at 18,000 ft in Ladakh Himalayas for peak physical stamina.',
            'description' => 'Lab-tested with Certificate of Analysis (COA) guaranteeing zero heavy metals. Boosts stamina, cognitive focus, cellular energy, and natural vitality.',
            'featured_image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&auto=format&fit=crop&q=80',
            'is_featured' => true,
            'status' => 'active',
        ]);

        // 12. Seed a Real Multi-Vendor Order (Customer bought from Jaipur Handloom & Deccan Tech)
        $order = Order::create([
            'order_number' => 'ORD-BB-2609-101',
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'city' => 'Pune',
            'postal_code' => '411045',
            'subtotal' => 1899.00 + 4999.00, // ₹6,898.00
            'shipping_fee' => 99.00,
            'tax_amount' => 344.90, // GST calculation
            'total_amount' => 7341.90,
            'payment_method' => 'upi',
            'payment_status' => 'paid',
            'status' => 'processing',
            'notes' => 'Please call on arrival at Shivalik Residency gate.',
        ]);

        // Vendor 1 Sub-order (Jaipuri Quilt)
        $vo1 = VendorOrder::create([
            'order_id' => $order->id,
            'vendor_id' => $vendor1->id,
            'subtotal' => 1899.00,
            'commission_rate' => 10.00,
            'commission_amount' => 189.90,
            'vendor_earnings' => 1709.10,
            'status' => 'shipped',
            'shipping_carrier' => 'Delhivery Express',
            'tracking_number' => 'DEL-9281-4921-IN',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'vendor_order_id' => $vo1->id,
            'vendor_id' => $vendor1->id,
            'product_id' => $p1->id,
            'product_name' => $p1->name,
            'product_sku' => $p1->sku,
            'product_image' => $p1->featured_image,
            'price' => $p1->price,
            'quantity' => 1,
            'total' => 1899.00,
        ]);

        // Vendor 3 Sub-order (SonicPro ANC Headphones)
        $vo2 = VendorOrder::create([
            'order_id' => $order->id,
            'vendor_id' => $vendor3->id,
            'subtotal' => 4999.00,
            'commission_rate' => 12.00,
            'commission_amount' => 599.88,
            'vendor_earnings' => 4399.12,
            'status' => 'processing',
            'shipping_carrier' => 'BlueDart Surface',
            'tracking_number' => 'BLU-8821-3310-IN',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'vendor_order_id' => $vo2->id,
            'vendor_id' => $vendor3->id,
            'product_id' => $p7->id,
            'product_name' => $p7->name,
            'product_sku' => $p7->sku,
            'product_image' => $p7->featured_image,
            'price' => $p7->price,
            'quantity' => 1,
            'total' => 4999.00,
        ]);

        // 13. Seed Sample Payout Requests
        PayoutRequest::create([
            'vendor_id' => $vendor1->id,
            'amount' => 5000.00,
            'payout_method' => 'bank_transfer',
            'payout_details' => 'State Bank of India - IFSC: SBIN0001234, Acct: 30891283891',
            'status' => 'approved',
            'admin_note' => 'Disbursed via IMPS batch Ref #IMPS9821831.',
        ]);

        PayoutRequest::create([
            'vendor_id' => $vendor3->id,
            'amount' => 12000.00,
            'payout_method' => 'bank_transfer',
            'payout_details' => 'HDFC Bank - IFSC: HDFC0000456, Acct: 5010023912838',
            'status' => 'pending',
            'admin_note' => null,
        ]);

        // 14. Seed Customer Reviews
        Review::create([
            'product_id' => $p1->id,
            'user_id' => $customer->id,
            'rating' => 5,
            'comment' => 'The quilt is extraordinarily soft and lightweight yet remarkably warm! The block printing is pure artistry. Arrived in 3 days in Pune.',
        ]);

        Review::create([
            'product_id' => $p7->id,
            'user_id' => $customer->id,
            'rating' => 5,
            'comment' => 'Audio clarity and bass depth rival international flagship brands. The active noise cancellation on Mumbai-Pune trains was superb.',
        ]);

        Review::create([
            'product_id' => $p4->id,
            'user_id' => $customer->id,
            'rating' => 5,
            'comment' => 'The Tellicherry pepper aroma fills the kitchen the second you open the grinder. 100% authentic Kerala quality.',
        ]);
    }
}
