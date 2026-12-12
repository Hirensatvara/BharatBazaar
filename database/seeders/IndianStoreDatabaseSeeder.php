<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReplacement;
use App\Models\PaymentTransaction;
use App\Models\PayoutRequest;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\VendorOrder;
use App\Models\VendorProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class IndianStoreDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        echo "--> [1/6] Disabling Foreign Key Checks and purging existing marketplace inventory & orders...\n";
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Delete existing transaction, replacement, order and cart records
        DB::table('order_replacements')->truncate();
        DB::table('payment_transactions')->truncate();
        DB::table('order_items')->truncate();
        DB::table('vendor_orders')->truncate();
        DB::table('orders')->truncate();
        DB::table('payout_requests')->truncate();
        DB::table('reviews')->truncate();
        if (DB::getSchemaBuilder()->hasTable('cart_items')) {
            DB::table('cart_items')->truncate();
        }

        // Delete all existing products, vendor profiles, and categories
        DB::table('products')->truncate();
        DB::table('vendor_profiles')->truncate();
        DB::table('categories')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        echo "    ✔ Existing categories, products, vendor profiles, orders, and cart items completely cleared!\n\n";

        // ==========================================
        // 2. ENSURE PRIMARY USERS (Admin, Customer, Vendors)
        // ==========================================
        echo "--> [2/6] Setting up verified user accounts...\n";

        // Super Admin (Hiren Sathvara)
        $admin = User::firstOrNew(['email' => 'satvarahiren196@gmail.com']);
        $admin->name = 'Hiren Sathvara';
        $admin->role = 'admin';
        if (!$admin->exists) {
            $admin->password = Hash::make('password');
        }
        $admin->phone = '+91 98765 43210';
        $admin->address = 'Naroda, Ahmedabad, Gujarat 382330';
        $admin->status = 'active';
        $admin->email_verified_at = now();
        $admin->save();

        // Customer (Raj Parmar)
        $customer = User::firstOrNew(['email' => 'hirensatvara7@gmail.com']);
        $customer->name = 'Raj Parmar';
        $customer->role = 'customer';
        if (!$customer->exists) {
            $customer->password = Hash::make('password');
        }
        $customer->phone = '+91 98234 56789';
        $customer->address = 'B-402, Shivalik Heights, SG Highway, Ahmedabad, Gujarat 380054';
        $customer->status = 'active';
        $customer->email_verified_at = now();
        $customer->save();

        // Vendor 1: Hitesh Sathvara (Shree Ganesh Electronics)
        $vendorUser1 = User::firstOrNew(['email' => 'hbsatvara@gmail.com']);
        $vendorUser1->name = 'Hitesh Sathvara';
        $vendorUser1->role = 'vendor';
        if (!$vendorUser1->exists) {
            $vendorUser1->password = Hash::make('password');
        }
        $vendorUser1->phone = '+91 98980 12345';
        $vendorUser1->address = 'Lamington Road, Grant Road, Mumbai, Maharashtra 400007';
        $vendorUser1->status = 'active';
        $vendorUser1->email_verified_at = now();
        $vendorUser1->save();

        // Vendor 2: Rajesh Patel (Surat Silk Sarees)
        $vendorUser2 = User::firstOrNew(['email' => 'surat.sarees@bharatbazaar.com']);
        $vendorUser2->name = 'Rajesh Patel';
        $vendorUser2->role = 'vendor';
        $vendorUser2->password = Hash::make('password');
        $vendorUser2->phone = '+91 98251 77889';
        $vendorUser2->address = 'Ring Road Textile Market, Surat, Gujarat 395002';
        $vendorUser2->status = 'active';
        $vendorUser2->email_verified_at = now();
        $vendorUser2->save();

        // Vendor 3: Ananya Menon (Kerala Malabar Spices)
        $vendorUser3 = User::firstOrNew(['email' => 'kerala.spices@bharatbazaar.com']);
        $vendorUser3->name = 'Ananya Menon';
        $vendorUser3->role = 'vendor';
        $vendorUser3->password = Hash::make('password');
        $vendorUser3->phone = '+91 94471 88990';
        $vendorUser3->address = 'Spice Market Road, Mattancherry, Fort Kochi, Kerala 682002';
        $vendorUser3->status = 'active';
        $vendorUser3->email_verified_at = now();
        $vendorUser3->save();

        // Vendor 4: Vikramaditya Singh (Jaipur Royal Handicrafts)
        $vendorUser4 = User::firstOrNew(['email' => 'jaipur.crafts@bharatbazaar.com']);
        $vendorUser4->name = 'Vikramaditya Singh';
        $vendorUser4->role = 'vendor';
        $vendorUser4->password = Hash::make('password');
        $vendorUser4->phone = '+91 98290 11223';
        $vendorUser4->address = 'Johari Bazaar, Pink City, Jaipur, Rajasthan 302003';
        $vendorUser4->status = 'active';
        $vendorUser4->email_verified_at = now();
        $vendorUser4->save();

        // Vendor 5: Acharya Meera Joshi (Kashi Herbal Ayurveda)
        $vendorUser5 = User::firstOrNew(['email' => 'kashi.ayurveda@bharatbazaar.com']);
        $vendorUser5->name = 'Acharya Meera Joshi';
        $vendorUser5->role = 'vendor';
        $vendorUser5->password = Hash::make('password');
        $vendorUser5->phone = '+91 98390 44556';
        $vendorUser5->address = 'Dashashwamedh Ghat Road, Varanasi, Uttar Pradesh 221001';
        $vendorUser5->status = 'active';
        $vendorUser5->email_verified_at = now();
        $vendorUser5->save();

        // Vendor 6: Sanjay Gaikwad (Kolhapur Royal Footwear)
        $vendorUser6 = User::firstOrNew(['email' => 'kolhapur.footwear@bharatbazaar.com']);
        $vendorUser6->name = 'Sanjay Gaikwad';
        $vendorUser6->role = 'vendor';
        $vendorUser6->password = Hash::make('password');
        $vendorUser6->phone = '+91 98220 55667';
        $vendorUser6->address = 'Shivaji Market, Kolhapur, Maharashtra 416002';
        $vendorUser6->status = 'active';
        $vendorUser6->email_verified_at = now();
        $vendorUser6->save();

        echo "    ✔ Admin ({$admin->email}), Customer ({$customer->email}), and 6 Vendor accounts ready!\n\n";

        // ==========================================
        // 3. CREATE INDIAN MARKETPLACE CATEGORIES
        // ==========================================
        echo "--> [3/6] Creating Authentic Indian Marketplace Categories...\n";

        $catEthnic = Category::create([
            'name'        => 'Ethnic Wear & Sarees',
            'slug'        => 'ethnic-wear-sarees',
            'icon'        => 'shirt',
            'image'       => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=800&auto=format&fit=crop&q=80',
            'description' => 'Pure Banarasi silk sarees, royal Kanjeevaram weaves, Lucknowi Chikankari kurtas, bridal lehengas, and designer ethnic wear.',
            'is_featured' => true,
            'status'      => 'active',
        ]);

        $catElectronics = Category::create([
            'name'        => 'Electronics & Gadgets',
            'slug'        => 'electronics-gadgets',
            'icon'        => 'laptop',
            'image'       => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=800&auto=format&fit=crop&q=80',
            'description' => 'Flagship smartphones, true wireless earbuds, AMOLED smartwatches, fast chargers, and smart Indian tech essentials.',
            'is_featured' => true,
            'status'      => 'active',
        ]);

        $catSpices = Category::create([
            'name'        => 'Pure Indian Spices & Kirana',
            'slug'        => 'indian-spices-kirana',
            'icon'        => 'seedling',
            'image'       => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=800&auto=format&fit=crop&q=80',
            'description' => 'Single-origin Malabar black pepper, Kashmiri pure saffron, Wayanad green cardamom, and organic cold-pressed oils direct from plantations.',
            'is_featured' => true,
            'status'      => 'active',
        ]);

        $catHandicrafts = Category::create([
            'name'        => 'Handicrafts & Heritage Decor',
            'slug'        => 'handicrafts-heritage-decor',
            'icon'        => 'palette',
            'image'       => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=800&auto=format&fit=crop&q=80',
            'description' => 'Authentic Jaipur blue pottery, solid brass pooja diyas, hand-carved mandir idols, and pure cotton Jaipuri razai quilts.',
            'is_featured' => true,
            'status'      => 'active',
        ]);

        $catAyurveda = Category::create([
            'name'        => 'Ayurveda & Herbal Wellness',
            'slug'        => 'ayurveda-herbal-wellness',
            'icon'        => 'spa',
            'image'       => 'https://images.unsplash.com/photo-1608248597359-20f590ff39ef?w=800&auto=format&fit=crop&q=80',
            'description' => 'Classical Charaka Samhita herbal remedies: Pure Himalayan Shilajit, Kumkumadi miracle facial oil, Ashwagandha gold, and Amla chyawanprash.',
            'is_featured' => true,
            'status'      => 'active',
        ]);

        $catFootwear = Category::create([
            'name'        => 'Traditional Footwear & Mojaris',
            'slug'        => 'traditional-footwear-mojaris',
            'icon'        => 'shoe-prints',
            'image'       => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&auto=format&fit=crop&q=80',
            'description' => 'Hand-stitched genuine Kolhapuri leather chappals, royal Rajasthani embroidered wedding juttis, and comfortable daily ethnic footwear.',
            'is_featured' => true,
            'status'      => 'active',
        ]);

        echo "    ✔ 6 Rich Indian categories established with high-res imagery!\n\n";

        // ==========================================
        // 4. CREATE INDIAN SHOPS / VENDOR PROFILES
        // ==========================================
        echo "--> [4/6] Creating Authentic Indian Shops & Vendor Profiles...\n";

        // Shop 1: Shree Ganesh Electronics (Hitesh Sathvara)
        $shopElectronics = VendorProfile::create([
            'user_id'         => $vendorUser1->id,
            'store_name'      => 'Shree Ganesh Electronics & Mobiles',
            'slug'            => 'shree-ganesh-electronics',
            'description'     => "Mumbai's trusted hub for 100% genuine electronics, Android & iOS smartphones, premium wireless audio, smart wearables, and studio accessories with full manufacturer warranty and GST invoice.",
            'phone'           => '+91 98980 12345',
            'address'         => 'Shop No 14, Lamington Road, Grant Road, Mumbai, Maharashtra 400007',
            'logo'            => 'https://images.unsplash.com/photo-1550009158-9ebf69173e03?w=300&auto=format&fit=crop&q=80',
            'banner'          => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 10.00,
            'balance'         => 24500.00,
            'status'          => 'approved',
        ]);

        // Shop 2: Surat Heritage Silk & Banarasi Sarees
        $shopSarees = VendorProfile::create([
            'user_id'         => $vendorUser2->id,
            'store_name'      => 'Surat Heritage Silk & Banarasi Sarees',
            'slug'            => 'surat-heritage-silk-sarees',
            'description'     => "Authentic handloom silk weavers directly from Surat textile hub and Varanasi. Specializing in pure Katan Banarasi silk, bridal Zari sarees, Kanjeevaram weaves, and hand-embroidered Lucknowi Chikankari kurtas.",
            'phone'           => '+91 98251 77889',
            'address'         => 'Plot 42, Millenium Textile Market, Ring Road, Surat, Gujarat 395002',
            'logo'            => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?w=300&auto=format&fit=crop&q=80',
            'banner'          => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 10.00,
            'balance'         => 18900.00,
            'status'          => 'approved',
        ]);

        // Shop 3: Kerala Malabar Spices & Organic Estate
        $shopSpices = VendorProfile::create([
            'user_id'         => $vendorUser3->id,
            'store_name'      => 'Kerala Malabar Spices & Organic Estate',
            'slug'            => 'kerala-malabar-spices',
            'description'     => "Direct harvest from lush plantations of Wayanad and the Western Ghats: Grade-1 unadulterated Tellicherry black pepper, organic green cardamom, sun-dried cinnamon, and cold-pressed virgin coconut oil.",
            'phone'           => '+91 94471 88990',
            'address'         => 'Spice Market Road, Mattancherry, Fort Kochi, Kerala 682002',
            'logo'            => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=300&auto=format&fit=crop&q=80',
            'banner'          => 'https://images.unsplash.com/photo-1509358271058-acd22cc93898?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 8.00,
            'balance'         => 12400.00,
            'status'          => 'approved',
        ]);

        // Shop 4: Jaipur Royal Handicrafts & Blue Pottery
        $shopHandicrafts = VendorProfile::create([
            'user_id'         => $vendorUser4->id,
            'store_name'      => 'Jaipur Royal Handicrafts & Blue Pottery',
            'slug'            => 'jaipur-royal-handicrafts',
            'description'     => "Award-winning master artisans in the Pink City crafting traditional Sanganeri hand-block prints, pure cotton Jaipuri razai quilts, handmade blue pottery decorative vases, and solid brass pooja lamps.",
            'phone'           => '+91 98290 11223',
            'address'         => 'Johari Bazaar, Pink City, Jaipur, Rajasthan 302003',
            'logo'            => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=300&auto=format&fit=crop&q=80',
            'banner'          => 'https://images.unsplash.com/photo-1598387993441-a364f854c3e1?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 10.00,
            'balance'         => 16300.00,
            'status'          => 'approved',
        ]);

        // Shop 5: Kashi Herbal Ayurveda & Rasashastra
        $shopAyurveda = VendorProfile::create([
            'user_id'         => $vendorUser5->id,
            'store_name'      => 'Kashi Herbal Ayurveda & Rasashastra',
            'slug'            => 'kashi-herbal-ayurveda',
            'description'     => "Time-tested classical Ayurvedic remedies prepared strictly according to Charaka Samhita guidelines. Ayush Ministry certified, chemical-free, lab-tested, and 100% cruelty-free natural care from the spiritual capital Varanasi.",
            'phone'           => '+91 98390 44556',
            'address'         => 'Dashashwamedh Ghat Road, Varanasi, Uttar Pradesh 221001',
            'logo'            => 'https://images.unsplash.com/photo-1608248597359-20f590ff39ef?w=300&auto=format&fit=crop&q=80',
            'banner'          => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 10.00,
            'balance'         => 14200.00,
            'status'          => 'approved',
        ]);

        // Shop 6: Kolhapur Royal Leather Mojaris & Chappals
        $shopFootwear = VendorProfile::create([
            'user_id'         => $vendorUser6->id,
            'store_name'      => 'Kolhapur Royal Leather Footwear',
            'slug'            => 'kolhapur-royal-footwear',
            'description'     => "Handcrafted genuine vegetable-tanned leather Kolhapuri chappals, traditional wedding juttis, and ethnic mojaris handcrafted by 3rd-generation cobblers of Kolhapur.",
            'phone'           => '+91 98220 55667',
            'address'         => 'Shop 8, Shivaji Market, Kolhapur, Maharashtra 416002',
            'logo'            => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=300&auto=format&fit=crop&q=80',
            'banner'          => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=1600&auto=format&fit=crop&q=80',
            'commission_rate' => 10.00,
            'balance'         => 8500.00,
            'status'          => 'approved',
        ]);

        echo "    ✔ 6 Distinct Indian shops initialized across Gujarat, Maharashtra, Kerala, Rajasthan & UP!\n\n";

        // ==========================================
        // 5. SEED PRODUCTS FOR EACH INDIAN STORE
        // ==========================================
        echo "--> [5/6] Cataloging High-Quality Indian Products with INR Pricing & 7-Day Guarantee...\n";

        // --- Products for Shop 1 (Shree Ganesh Electronics) ---
        Product::create([
            'vendor_id'         => $shopElectronics->id,
            'category_id'       => $catElectronics->id,
            'name'              => 'OnePlus Nord CE 4 5G (Celadon Marble, 8GB RAM, 128GB Storage)',
            'slug'              => 'oneplus-nord-ce-4-5g-celadon-marble',
            'sku'               => 'SGE-OP-CE4',
            'price'             => 24999.00,
            'compare_price'     => 27999.00,
            'stock'             => 35,
            'short_description' => 'Qualcomm Snapdragon 7 Gen 3, 100W SUPERVOOC fast charging, 5500mAh battery, and Sony LYT-600 OIS camera.',
            'description'       => "Experience flagship speed and style with the OnePlus Nord CE 4 5G.\n\nKey Highlights:\n- 6.7-inch 120Hz Fluid AMOLED Display (FHD+)\n- Snapdragon 7 Gen 3 octa-core processor with 8GB LPDDR4X RAM\n- 50MP Sony LYT-600 main camera with Optical Image Stabilization (OIS)\n- 100W SUPERVOOC charging: 1 to 100% in just 29 minutes\n- Massive 5500mAh 4-year health battery\n- OxygenOS 14 based on Android 14 with 2 years of Android updates",
            'featured_image'    => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopElectronics->id,
            'category_id'       => $catElectronics->id,
            'name'              => 'boAt Airdopes 141 ANC TWS Earbuds (42H Playtime, 32dB ANC)',
            'slug'              => 'boat-airdopes-141-anc-tws-earbuds',
            'sku'               => 'SGE-BOAT-141ANC',
            'price'             => 1499.00,
            'compare_price'     => 2990.00,
            'stock'             => 80,
            'short_description' => 'Up to 32dB Active Noise Cancellation, ASAP Charge (10 mins = 150 mins), quad mic ENx technology, and low latency beast mode.',
            'description'       => "Shut out ambient chaos and dive straight into high-fidelity thumping bass with boAt Airdopes 141 ANC.\n\nHighlights:\n- Active Noise Cancellation up to 32dB\n- Quad Mics with ENx noise cancellation for crystal clear calling\n- 10mm dynamic bass drivers engineered for Indian music\n- Up to 42 hours total battery playtime with fast charging case\n- IPX5 sweat and splash resistance",
            'featured_image'    => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopElectronics->id,
            'category_id'       => $catElectronics->id,
            'name'              => 'Noise ColorFit Ultra 3 Bluetooth Calling Smartwatch (1.96" AMOLED)',
            'slug'              => 'noise-colorfit-ultra-3-smartwatch',
            'sku'               => 'SGE-NOISE-U3',
            'price'             => 2999.00,
            'compare_price'     => 7999.00,
            'stock'             => 45,
            'short_description' => '1.96-inch Always-on AMOLED display, metallic chassis, Tru Sync single-chip BT calling, and 7-day battery.',
            'description'       => "The Noise ColorFit Ultra 3 redefines smartwatch luxury with an edge-to-edge 1.96-inch AMOLED display and premium metallic build.\n\nHighlights:\n- 1.96-inch AMOLED Display with 410x502 resolution\n- Tru Sync Bluetooth calling with quick dial pad and contact storage\n- 100+ sports modes with auto workout detection\n- 24/7 SpO2, heart rate, sleep monitoring, and stress tracker\n- 7-day battery life on typical use with fast magnetic charging",
            'featured_image'    => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopElectronics->id,
            'category_id'       => $catElectronics->id,
            'name'              => 'Portronics Konnect Pro 65W Fast Charging Braided Type-C Cable (1.5M)',
            'slug'              => 'portronics-konnect-pro-65w-braided-cable',
            'sku'               => 'SGE-PORT-65W',
            'price'             => 399.00,
            'compare_price'     => 799.00,
            'stock'             => 120,
            'short_description' => 'Heavy-duty nylon braided 65W Power Delivery cable for smartphones, iPads, and MacBooks with 480Mbps data sync.',
            'description'       => "Built tough to outlast ordinary charging cables. The Portronics Konnect Pro delivers high-speed 65W USB-PD charging.\n\nHighlights:\n- Supports up to 65W fast charging for phones, tablets, and laptops\n- Zinc alloy connectors with reinforced bend protection\n- Tangle-free high-density nylon braiding\n- 1.5-meter extended reach for convenient desk and bed use",
            'featured_image'    => 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        // --- Products for Shop 2 (Surat Heritage Silk & Banarasi Sarees) ---
        Product::create([
            'vendor_id'         => $shopSarees->id,
            'category_id'       => $catEthnic->id,
            'name'              => 'Pure Katan Banarasi Silk Handwoven Bridal Saree with Gold Zari Border',
            'slug'              => 'pure-katan-banarasi-silk-bridal-saree',
            'sku'               => 'SHS-BANARASI-01',
            'price'             => 5499.00,
            'compare_price'     => 8999.00,
            'stock'             => 25,
            'short_description' => 'Handwoven on traditional pit looms in Varanasi with pure mulberry silk yarns and intricately detailed gold zari bridal work.',
            'description'       => "A masterpiece of timeless Indian royalty. Hand-crafted by generational master weavers in Varanasi.\n\nHighlights:\n- Saree Fabric: 100% Pure Katan Mulberry Silk with Silk Mark Assurance\n- Weaving Technique: Traditional Kadwa & Jaal gold metallic zari weave\n- Length: 5.5 meters saree + 0.8 meter matching unstitched blouse piece\n- Occasions: Weddings, Karwa Chauth, Diwali, and grand festive galas\n- Care: Dry clean only to preserve natural silk luster",
            'featured_image'    => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopSarees->id,
            'category_id'       => $catEthnic->id,
            'name'              => 'Royal Kanjeevaram Soft Silk Traditional Temple Border Saree',
            'slug'              => 'royal-kanjeevaram-soft-silk-temple-border-saree',
            'sku'               => 'SHS-KANJEE-02',
            'price'             => 4299.00,
            'compare_price'     => 6999.00,
            'stock'             => 30,
            'short_description' => 'Exquisite South Indian soft silk saree featuring authentic Korvai temple border and rich contrasting pallu.',
            'description'       => "Celebrate festive splendor with this regal Kanjeevaram soft silk saree.\n\nHighlights:\n- Body: Vibrant jewel tone with subtle embossed peacock motifs\n- Border: Contrasting grand temple zari border woven with pure threads\n- Blouse: Included running heavy brocade designer blouse piece\n- Fall & Pico: Pre-stitched edge pico done for immediate wear\n- Lightweight drape suitable for all-day comfort",
            'featured_image'    => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopSarees->id,
            'category_id'       => $catEthnic->id,
            'name'              => 'Lucknowi Chikankari Hand-Embroidered Pure Georgette Kurta Set',
            'slug'              => 'lucknowi-chikankari-hand-embroidered-kurta-set',
            'sku'               => 'SHS-CHIKAN-03',
            'price'             => 2199.00,
            'compare_price'     => 3499.00,
            'stock'             => 40,
            'short_description' => 'Authentic hand-embroidered Bakhiya and Phanda stitches on featherlight pastel georgette with matching palazzo and dupatta.',
            'description'       => "Straight from the artisan lanes of Lucknow, this 3-piece Chikankari set embodies pure feminine grace.\n\nHighlights:\n- Kurta & Bottom Fabric: Fine Pure Viscose Georgette\n- Embroidery: 100% authentic hand-done Chikankari needlework with subtle mukaish accents\n- Set Contents: Stitched Kurta, comfortable wide-leg Palazzo, and matching Chiffon Dupatta\n- Inner Slip: Free dyed cotton inner lining included",
            'featured_image'    => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopSarees->id,
            'category_id'       => $catEthnic->id,
            'name'              => 'Jaipuri Bandhani Printed Pure Georgette Saree with Gotta Patti Work',
            'slug'              => 'jaipuri-bandhani-printed-georgette-saree-gotta-patti',
            'sku'               => 'SHS-BANDH-04',
            'price'             => 1899.00,
            'compare_price'     => 2999.00,
            'stock'             => 50,
            'short_description' => 'Traditional Rajasthani tie & dye Bandhej motif saree highlighted with hand-stitched gotta patti border.',
            'description'       => "Bright, cheerful, and traditionally auspicious. Hand-dyed using traditional Rajasthani Bandhani techniques.\n\nHighlights:\n- Fabric: Soft flowy 60g pure georgette\n- Craft: Authentic tie-dye Bandhej dots with golden gotta patti border\n- Saree Length: 6.3 meters including 0.8m unstitched contrast raw silk blouse piece",
            'featured_image'    => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        // --- Products for Shop 3 (Kerala Malabar Spices & Organic Estate) ---
        Product::create([
            'vendor_id'         => $shopSpices->id,
            'category_id'       => $catSpices->id,
            'name'              => 'Grade-A Royal Tellicherry Whole Black Pepper (500g Vacuum Pack)',
            'slug'              => 'grade-a-royal-tellicherry-whole-black-pepper-500g',
            'sku'               => 'KMS-PEPPER-01',
            'price'             => 649.00,
            'compare_price'     => 899.00,
            'stock'             => 90,
            'short_description' => 'Jumbo size (4.25mm+) berries hand-harvested in Wayanad, high piperine content, intense citrus-woody aroma.',
            'description'       => "Tellicherry Garbled Special Extra Bold (TGSEB) is the crown jewel of Indian black pepper.\n\nHighlights:\n- Harvest Region: Wayanad high-ranges, Kerala (Certified Single Estate)\n- Berry Size: Hand-graded jumbo berries (over 4.25mm diameter)\n- Aroma & Heat: Unmatched floral zest balanced with bold natural heat\n- Processing: Sun-dried naturally without artificial polishes or dyes\n- Packaging: Triple-layer airtight vacuum sealed for 24-month aroma lock",
            'featured_image'    => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopSpices->id,
            'category_id'       => $catSpices->id,
            'name'              => 'Kashmiri Mongra Pure Saffron (A++ Grade Kesar, 2 Grams with Lab Test)',
            'slug'              => 'kashmiri-mongra-pure-saffron-kesar-2g',
            'sku'               => 'KMS-KESAR-02',
            'price'             => 999.00,
            'compare_price'     => 1499.00,
            'stock'             => 60,
            'short_description' => '100% authentic Pampore saffron stigmas with zero yellow styles. ISO 3632 certified grade 1 crocin coloring power.',
            'description'       => "Hand-picked from the sacred purple crocus blooms of Pampore, Kashmir.\n\nHighlights:\n- Type: Pure Mongra (only deep red stigmas without floral waste)\n- Crocin Level: >240 coloring strength (Highest Grade 1)\n- Uses: Biryani, kheer, saffron milk for pregnant mothers, festive sweets, and ayurvedic skincare\n- Packaging: Hermetically sealed glass vial in velvet presentation box",
            'featured_image'    => 'https://images.unsplash.com/photo-1509358271058-acd22cc93898?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopSpices->id,
            'category_id'       => $catSpices->id,
            'name'              => 'Wayanad Organic Green Cardamom Jumbo Pods (250g Jar)',
            'slug'              => 'wayanad-organic-green-cardamom-jumbo-pods-250g',
            'sku'               => 'KMS-ELAICHI-03',
            'price'             => 799.00,
            'compare_price'     => 1150.00,
            'stock'             => 70,
            'short_description' => '8mm+ bold green cardamom pods filled with jet black aromatic seeds, farm-fresh from Cardamom Hills.',
            'description'       => "Known as the Queen of Spices, our green cardamom is harvested at peak maturity.\n\nHighlights:\n- Origin: Idukki & Wayanad hill slopes, Kerala\n- Pod Size: 8mm bold green pods with high essential oil content\n- Unbleached: Retains natural olive green shade without sulfur or chemical treatment\n- Ideal for Indian chai, biryani tempering, and gourmet desserts",
            'featured_image'    => 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopSpices->id,
            'category_id'       => $catSpices->id,
            'name'              => 'Cold-Pressed Virgin Kerala Coconut Oil (1 Litre Glass Bottle)',
            'slug'              => 'cold-pressed-virgin-kerala-coconut-oil-1l',
            'sku'               => 'KMS-COCO-04',
            'price'             => 449.00,
            'compare_price'     => 650.00,
            'stock'             => 85,
            'short_description' => 'Extracted from fresh mature coconuts within 48 hours of harvest. Unrefined, unbleached, and non-hydrogenated.',
            'description'       => "Pure edible virgin coconut oil prepared using traditional wood-pressed (chekku) methods.\n\nHighlights:\n- Raw & 100% Unrefined: Retains pure coconut aroma and natural MCTs\n- Multi-purpose: Ideal for healthy keto cooking, hair nourishment, and baby skin massage\n- 0% Trans Fats, Preservatives, or Artificial Solvents\n- Packed in dark eco-friendly UV-protected glass bottle",
            'featured_image'    => 'https://images.unsplash.com/photo-1526947425960-945c6e72858f?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        // --- Products for Shop 4 (Jaipur Royal Handicrafts & Blue Pottery) ---
        Product::create([
            'vendor_id'         => $shopHandicrafts->id,
            'category_id'       => $catHandicrafts->id,
            'name'              => 'Handcrafted Jaipur Blue Pottery Decorative Flower Vase (10 Inch)',
            'slug'              => 'handcrafted-jaipur-blue-pottery-flower-vase-10-inch',
            'sku'               => 'JRH-POTTERY-01',
            'price'             => 1299.00,
            'compare_price'     => 1999.00,
            'stock'             => 30,
            'short_description' => 'Authentic quartz-based glazed pottery handmade in Jaipur with traditional cobalt blue Mughal floral patterns.',
            'description'       => "Jaipur Blue Pottery is an ancient craft unique to Rajasthan, made without clay using ground quartz, raw glass, and gum.\n\nHighlights:\n- Height: 10 inches | Diameter: 5 inches\n- Hand-painted by master artisans using lead-free mineral oxides\n- Elegant Mughal floral motifs that never fade or discolor\n- Perfect centerpiece for living room tables, consoles, and giftings",
            'featured_image'    => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopHandicrafts->id,
            'category_id'       => $catHandicrafts->id,
            'name'              => 'Antique Brass Lord Ganesha Idol on Lotus Base for Home Mandir',
            'slug'              => 'antique-brass-lord-ganesha-idol-home-mandir',
            'sku'               => 'JRH-GANESHA-02',
            'price'             => 2499.00,
            'compare_price'     => 3999.00,
            'stock'             => 20,
            'short_description' => 'Solid brass cast idol weighing 1.6 kg with fine antique finish and intricate hand-carved ornaments.',
            'description'       => "Invite auspiciousness, prosperity, and wisdom into your home with this magnificent brass Ganesha idol.\n\nHighlights:\n- Material: 100% Solid Brass with protective lacquer polish\n- Weight: 1.62 kg | Height: 7.5 inches\n- Detail: Fine facial expression, Modak in hand, blessing posture, and lotus pedestal\n- Ideal for Griha Pravesh (Housewarming), Diwali Puja, and office dashboards",
            'featured_image'    => 'https://images.unsplash.com/photo-1567591974745-a97491741f22?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopHandicrafts->id,
            'category_id'       => $catHandicrafts->id,
            'name'              => 'Royal Jaipuri Pure Cotton Hand-Block Print Double Bed Razai (Quilt)',
            'slug'              => 'royal-jaipuri-cotton-hand-block-print-razai-quilt',
            'sku'               => 'JRH-RAZAI-03',
            'price'             => 1899.00,
            'compare_price'     => 2799.00,
            'stock'             => 40,
            'short_description' => 'Superfine mulmul cotton shell hand-quilted with pure organic carded cotton for featherlight winter warmth.',
            'description'       => "Experience legendary warmth and softness with an authentic Jaipuri cotton quilt.\n\nHighlights:\n- Size: 90 x 108 inches (Standard King/Double Bed)\n- Shell: 100% Breathable Fine Mulmul Cotton with natural botanical dyes\n- Filling: 1.8 kg carded micro-cotton hand-stitched by village artisans\n- Reversible dual floral print with hypoallergenic insulation",
            'featured_image'    => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopHandicrafts->id,
            'category_id'       => $catHandicrafts->id,
            'name'              => 'Traditional Brass Peacock Diya Set for Pooja & Mandir (Pair of 2)',
            'slug'              => 'traditional-brass-peacock-diya-set-pair-of-2',
            'sku'               => 'JRH-DIYA-04',
            'price'             => 899.00,
            'compare_price'     => 1499.00,
            'stock'             => 60,
            'short_description' => 'Heavy brass oil lamps featuring majestic peacock crown crests with deep oil reservoirs for long burning.',
            'description'       => "Illuminate your sacred space with handcrafted peacock brass diyas.\n\nHighlights:\n- Quantity: Set of 2 matching brass lamps\n- Height: 6 inches each | Sturdy weighted base prevents tipping\n- Capacity: Holds sufficient ghee/oil for over 4 hours of uninterrupted burning\n- Perfect for daily aarti, Diwali, Navratri, and wedding gifts",
            'featured_image'    => 'https://images.unsplash.com/photo-1604537466158-719b1972feb8?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        // --- Products for Shop 5 (Kashi Herbal Ayurveda & Rasashastra) ---
        Product::create([
            'vendor_id'         => $shopAyurveda->id,
            'category_id'       => $catAyurveda->id,
            'name'              => 'Pure Himalayan Shilajit Resin with Gold Dust (20g with Lab Certificate)',
            'slug'              => 'pure-himalayan-shilajit-resin-gold-dust-20g',
            'sku'               => 'KHA-SHILAJIT-01',
            'price'             => 1299.00,
            'compare_price'     => 1999.00,
            'stock'             => 55,
            'short_description' => 'Sourced above 18,000 ft in the Himalayas. Purified via traditional Shodhana with >75% Fulvic Acid and 84+ ionic minerals.',
            'description'       => "Unadulterated Himalayan Shilajit processed strictly in accordance with classical Ayurvedic Rasashastra.\n\nHighlights:\n- >75% Fulvic Acid concentration verified by third-party NABL lab reports\n- Enriched with Swarna Bhasma (Gold Dust) for heightened stamina, memory, and vigor\n- Dissolves completely in warm milk or green tea with zero residue\n- Includes measuring spoon and authentication certificate in each box",
            'featured_image'    => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopAyurveda->id,
            'category_id'       => $catAyurveda->id,
            'name'              => 'Authentic Kumkumadi Thailam Ayurvedic Miracle Night Face Serum (30ml)',
            'slug'              => 'authentic-kumkumadi-thailam-face-serum-30ml',
            'sku'               => 'KHA-KUMKUM-02',
            'price'             => 849.00,
            'compare_price'     => 1299.00,
            'stock'             => 70,
            'short_description' => 'Made with pure Kashmiri saffron, sandalwood, and 26 botanical herbs infused in sesame oil and goat milk.',
            'description'       => "The ancient royal beauty secret for glowing, blemish-free skin.\n\nHighlights:\n- Formulated as prescribed in Ashtanga Hridaya classical text\n- Natural reduction in pigmentation, dark circles, and fine expression lines\n- 100% Natural: Free from parabens, mineral oils, artificial fragrances, and sulfates\n- Suitable for all skin types, non-comedogenic night treatment",
            'featured_image'    => 'https://images.unsplash.com/photo-1608248597359-20f590ff39ef?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopAyurveda->id,
            'category_id'       => $catAyurveda->id,
            'name'              => 'Organic Ashwagandha Gold KSM-66 Stress & Vitality Capsules (60 Veg Caps)',
            'slug'              => 'organic-ashwagandha-gold-ksm-66-capsules-60',
            'sku'               => 'KHA-ASHWA-03',
            'price'             => 599.00,
            'compare_price'     => 899.00,
            'stock'             => 90,
            'short_description' => 'Standardized full-spectrum root extract (5% Withanolides) clinically shown to reduce cortisol, stress, and fatigue.',
            'description'       => "Clinically researched KSM-66 Ashwagandha root extract for stress relief, calm energy, and restorative sleep.\n\nHighlights:\n- 100% vegetarian pullulan capsules\n- Enhances cognitive clarity, natural immunity, and muscle recovery\n- Non-GMO, GMP certified, and Ayush Ministry compliant",
            'featured_image'    => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopAyurveda->id,
            'category_id'       => $catAyurveda->id,
            'name'              => 'Traditional Amla & Saffron Chyawanprash with 40+ Herbs (1 Kg Jar)',
            'slug'              => 'traditional-amla-saffron-chyawanprash-1kg',
            'sku'               => 'KHA-CHYAWAN-04',
            'price'             => 499.00,
            'compare_price'     => 750.00,
            'stock'             => 80,
            'short_description' => 'Prepared in pure A2 desi cow ghee with organic wild amla, Kashmiri kesar, raw forest honey, and jaggery.',
            'description'       => "Boost family immunity naturally through all seasons with ancient Charaka Samhita Chyawanprash.\n\nHighlights:\n- Zero refined white sugar: Sweetened naturally with chemical-free country jaggery and raw honey\n- Rich in natural Vitamin C and antioxidant flavonoids\n- Strengthens respiratory wellness and digestive vitality for adults and children",
            'featured_image'    => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        // --- Products for Shop 6 (Kolhapur Royal Leather Footwear) ---
        Product::create([
            'vendor_id'         => $shopFootwear->id,
            'category_id'       => $catFootwear->id,
            'name'              => 'Authentic Kolhapuri Handcrafted Pure Leather Tan Chappal for Men',
            'slug'              => 'authentic-kolhapuri-handcrafted-pure-leather-chappal-men',
            'sku'               => 'KRF-KOLHA-01',
            'price'             => 1199.00,
            'compare_price'     => 1899.00,
            'stock'             => 40,
            'short_description' => '100% genuine vegetable-tanned buffalo leather hand-braided with yellow nylon thread and traditional pom-pom detail.',
            'description'       => "The pride of Maharashtra. Hand-stitched without nails or synthetic chemicals by skilled cobblers of Kolhapur.\n\nHighlights:\n- Upper & Sole: 100% Full-grain buff leather with natural vegetable bark tanning\n- Ergonomic: Softens and molds perfectly to the shape of your feet with wear\n- Style: Pairs exceptionally well with kurtas, jeans, and ethnic dhotis\n- Breathable natural leather keeps feet cool in summer",
            'featured_image'    => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => true,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopFootwear->id,
            'category_id'       => $catFootwear->id,
            'name'              => 'Rajasthani Royal Embroidered Velvet Jutti / Mojari for Men',
            'slug'              => 'rajasthani-royal-embroidered-velvet-jutti-mojari-men',
            'sku'               => 'KRF-MOJARI-02',
            'price'             => 1499.00,
            'compare_price'     => 2499.00,
            'stock'             => 35,
            'short_description' => 'Rich maroon velvet upper adorned with hand-stitched golden zari embroidery, cushioned leather insole.',
            'description'       => "Step into royal wedding festivities with handcrafted Rajasthani mojaris.\n\nHighlights:\n- Material: Royal micro-velvet upper with genuine soft leather lining\n- Embroidery: Hand-done Dabka & Zari thread embroidery\n- Comfort: Double foam cushioned memory insole prevents shoe bites\n- Sole: Flexible genuine leather sole with grip rubber heel pad",
            'featured_image'    => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        Product::create([
            'vendor_id'         => $shopFootwear->id,
            'category_id'       => $catFootwear->id,
            'name'              => 'Hand-Embroidered Zari Ethnic Kolhapuri Slippers for Women',
            'slug'              => 'hand-embroidered-zari-ethnic-kolhapuri-slippers-women',
            'sku'               => 'KRF-WOMEN-03',
            'price'             => 899.00,
            'compare_price'     => 1499.00,
            'stock'             => 50,
            'short_description' => 'Golden zari strap with metallic ring accent, cushioned sole, and authentic handcrafted Kolhapuri silhouette.',
            'description'       => "Traditional charm blended with modern comfort for Indian women.\n\nHighlights:\n- Beautiful rose-gold zari thread braided upper strap\n- Soft padded footbed designed for festive dancing and all-day wear\n- Pairs perfectly with sarees, anarkalis, and everyday ethnic kurtis",
            'featured_image'    => 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=800&auto=format&fit=crop&q=80',
            'is_featured'       => false,
            'status'            => 'active',
        ]);

        echo "    ✔ 23 High-demand Indian products created across all 6 shops!\n\n";

        // ==========================================
        // 6. CREATE REALISTIC FRESH SEED ORDERS & REVIEWS
        // ==========================================
        echo "--> [6/6] Creating realistic initial orders and reviews for dashboards...\n";

        // Order 1: Delivered order from Shree Ganesh Electronics
        $pPhone = Product::where('sku', 'SGE-OP-CE4')->first();
        $order1 = Order::create([
            'order_number'     => 'ORD-IND-10001',
            'user_id'          => $customer->id,
            'customer_name'    => $customer->name,
            'customer_email'   => $customer->email,
            'customer_phone'   => $customer->phone,
            'shipping_address' => $customer->address,
            'city'             => 'Ahmedabad',
            'postal_code'      => '380054',
            'subtotal'         => 24999.00,
            'shipping_fee'     => 0.00,
            'tax_amount'       => 1249.95,
            'total_amount'     => 26248.95,
            'payment_method'   => 'upi',
            'payment_gateway'  => 'razorpay',
            'payment_id'       => 'pay_rzp_mock_live_01',
            'payment_status'   => 'paid',
            'status'           => 'delivered',
            'paid_at'          => now()->subDays(3),
            'notes'            => 'Please ring doorbell upon delivery.',
        ]);

        $commFee1 = round(24999.00 * ($shopElectronics->commission_rate / 100), 2);
        $vo1 = VendorOrder::create([
            'order_id'          => $order1->id,
            'vendor_id'         => $shopElectronics->id,
            'subtotal'          => 24999.00,
            'commission_rate'   => $shopElectronics->commission_rate,
            'commission_amount' => $commFee1,
            'vendor_earnings'   => 24999.00 - $commFee1,
            'status'            => 'delivered',
            'shipping_carrier'  => 'BlueDart Express',
            'tracking_number'   => 'BD982736451IN',
        ]);

        OrderItem::create([
            'order_id'        => $order1->id,
            'vendor_order_id' => $vo1->id,
            'vendor_id'       => $shopElectronics->id,
            'product_id'      => $pPhone->id,
            'product_name'    => $pPhone->name,
            'product_sku'     => $pPhone->sku,
            'product_image'   => $pPhone->featured_image,
            'price'           => $pPhone->price,
            'quantity'        => 1,
            'total'           => $pPhone->price,
        ]);

        PaymentTransaction::create([
            'order_id'           => $order1->id,
            'transaction_id'     => 'TXN-IND-991823',
            'gateway'            => 'razorpay',
            'payment_method'     => 'upi_instant',
            'amount'             => 26248.95,
            'currency'           => 'INR',
            'status'             => 'success',
            'gateway_order_id'   => 'order_rzp_ind_01',
            'gateway_payment_id' => 'pay_rzp_mock_live_01',
            'payer_name'         => $customer->name,
            'payer_email'        => $customer->email,
            'payer_phone'        => $customer->phone,
            'paid_at'            => now()->subDays(3),
        ]);

        // Customer Review for phone
        Review::create([
            'product_id' => $pPhone->id,
            'user_id'    => $customer->id,
            'rating'     => 5,
            'comment'    => 'Original OnePlus sealed unit with GST invoice received in 2 days via BlueDart! Superfast 100W charging is mindblowing.',
        ]);

        // Order 2: Processing order with Sarees and Spices (Multi-vendor order)
        $pSaree = Product::where('sku', 'SHS-BANARASI-01')->first();
        $pPepper = Product::where('sku', 'KMS-PEPPER-01')->first();
        $sub2 = $pSaree->price + $pPepper->price;
        $tax2 = round($sub2 * 0.05, 2);

        $order2 = Order::create([
            'order_number'     => 'ORD-IND-10002',
            'user_id'          => $customer->id,
            'customer_name'    => $customer->name,
            'customer_email'   => $customer->email,
            'customer_phone'   => $customer->phone,
            'shipping_address' => $customer->address,
            'city'             => 'Ahmedabad',
            'postal_code'      => '380054',
            'subtotal'         => $sub2,
            'shipping_fee'     => 0.00,
            'tax_amount'       => $tax2,
            'total_amount'     => $sub2 + $tax2,
            'payment_method'   => 'online',
            'payment_gateway'  => 'razorpay',
            'payment_id'       => 'pay_rzp_mock_live_02',
            'payment_status'   => 'paid',
            'status'           => 'processing',
            'paid_at'          => now()->subHours(6),
        ]);

        // Saree Sub-order
        $commFeeSaree = round($pSaree->price * ($shopSarees->commission_rate / 100), 2);
        $voSaree = VendorOrder::create([
            'order_id'          => $order2->id,
            'vendor_id'         => $shopSarees->id,
            'subtotal'          => $pSaree->price,
            'commission_rate'   => $shopSarees->commission_rate,
            'commission_amount' => $commFeeSaree,
            'vendor_earnings'   => $pSaree->price - $commFeeSaree,
            'status'            => 'processing',
        ]);

        OrderItem::create([
            'order_id'        => $order2->id,
            'vendor_order_id' => $voSaree->id,
            'vendor_id'       => $shopSarees->id,
            'product_id'      => $pSaree->id,
            'product_name'    => $pSaree->name,
            'product_sku'     => $pSaree->sku,
            'product_image'   => $pSaree->featured_image,
            'price'           => $pSaree->price,
            'quantity'        => 1,
            'total'           => $pSaree->price,
        ]);

        // Pepper Sub-order
        $commFeePepper = round($pPepper->price * ($shopSpices->commission_rate / 100), 2);
        $voPepper = VendorOrder::create([
            'order_id'          => $order2->id,
            'vendor_id'         => $shopSpices->id,
            'subtotal'          => $pPepper->price,
            'commission_rate'   => $shopSpices->commission_rate,
            'commission_amount' => $commFeePepper,
            'vendor_earnings'   => $pPepper->price - $commFeePepper,
            'status'            => 'processing',
        ]);

        OrderItem::create([
            'order_id'        => $order2->id,
            'vendor_order_id' => $voPepper->id,
            'vendor_id'       => $shopSpices->id,
            'product_id'      => $pPepper->id,
            'product_name'    => $pPepper->name,
            'product_sku'     => $pPepper->sku,
            'product_image'   => $pPepper->featured_image,
            'price'           => $pPepper->price,
            'quantity'        => 1,
            'total'           => $pPepper->price,
        ]);

        PaymentTransaction::create([
            'order_id'           => $order2->id,
            'transaction_id'     => 'TXN-IND-991824',
            'gateway'            => 'razorpay',
            'payment_method'     => 'card',
            'amount'             => $sub2 + $tax2,
            'currency'           => 'INR',
            'status'             => 'success',
            'gateway_order_id'   => 'order_rzp_ind_02',
            'gateway_payment_id' => 'pay_rzp_mock_live_02',
            'payer_name'         => $customer->name,
            'payer_email'        => $customer->email,
            'payer_phone'        => $customer->phone,
            'paid_at'            => now()->subHours(6),
        ]);

        echo "    ✔ Initial realistic multi-vendor orders with payment reconciliation & review ready!\n\n";
        echo "=== BHARATBAZAAR INDIAN STORE DATA SEEDED SUCCESSFULLY! ===\n";
    }
}
