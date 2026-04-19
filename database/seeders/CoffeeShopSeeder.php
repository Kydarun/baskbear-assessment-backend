<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\Outlet;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Tag;
use App\Models\Voucher;
use App\Models\ModifierGroup;
use App\Models\Modifier;
use App\Models\Discount;
use App\Models\OutletProductAvailability;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;

class CoffeeShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 0. Clean up storage
        Storage::disk('public')->deleteDirectory('flags');
        Storage::disk('public')->deleteDirectory('categories');
        Storage::disk('public')->deleteDirectory('products');

        // 1. Countries
        $malaysia = Country::create([
            'code' => 'MY',
            'locale' => 'en',
            'name' => 'Malaysia',
            'currency_code' => 'MYR',
            'flag' => $this->seedImage('flags/malaysia.png', 'flags/malaysia.png'),
            'tax_percentage' => 6.00
        ]);

        $thailand = Country::create([
            'code' => 'TH',
            'locale' => 'th',
            'name' => 'ประเทศไทย',
            'currency_code' => '฿',
            'flag' => $this->seedImage('flags/thailand.png', 'flags/thailand.png'),
            'tax_percentage' => 7.00
        ]);

        // 2. Outlets
        $klcc = Outlet::create([
            'country_id' => $malaysia->id,
            'phone' => '+6031234567',
            'coordinates' => DB::raw("ST_PointFromText('POINT(101.7117 3.1578)')"),
            'timezone' => 'Asia/Kuala_Lumpur',
            'en' => ['name' => 'Bask Bear KLCC', 'address' => 'KLCC, Kuala Lumpur'],
            'th' => ['name' => 'บาสก์แบร์ KLCC', 'address' => 'เคแอลซีซี กัวลาลัมเปอร์']
        ]);

        Outlet::create([
            'country_id' => $thailand->id,
            'phone' => '+6621234567',
            'coordinates' => DB::raw("ST_PointFromText('POINT(100.5348 13.7468)')"),
            'timezone' => 'Asia/Bangkok',
            'en' => ['name' => 'Bask Bear Siam Paragon', 'address' => 'Siam Paragon, Bangkok'],
            'th' => ['name' => 'บาสก์แบร์ สยามพารากอน', 'address' => 'สยามพารากอน กรุงเทพฯ']
        ]);

        // 3. Categories
        $categories = [
            ['slug' => 'coffee', 'en' => 'Coffee', 'th' => 'กาแฟ', 'image' => 'categories/coffee.png'],
            ['slug' => 'frappe', 'en' => 'Frappe', 'th' => 'แฟรปเป้', 'image' => 'categories/frappe.png'],
            ['slug' => 'tea', 'en' => 'Tea', 'th' => 'ชา', 'image' => 'categories/tea.png'],
            ['slug' => 'pastries', 'en' => 'Pastries', 'th' => 'พาสทรี', 'image' => 'categories/pastries.png'],
            ['slug' => 'sandwiches', 'en' => 'Sandwiches', 'th' => 'แซนวิช', 'image' => 'categories/sandwiches.png'],
            ['slug' => 'seasonal', 'en' => 'Seasonal', 'th' => 'ตามฤดูกาล', 'image' => 'categories/seasonal.png'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::create([
                'slug' => $cat['slug'],
                'image' => $this->seedImage($cat['image'], $cat['image']),
                'en' => ['name' => $cat['en'], 'description' => $cat['en'] . ' description'],
                'th' => ['name' => $cat['th'], 'description' => 'คำอธิบาย ' . $cat['th']]
            ]);
        }

        // 4. Products
        $productsData = [
            [
                'sku' => 'COF-AME',
                'en' => ['name' => 'Americano', 'description' => 'Classic black coffee'],
                'th' => ['name' => 'อเมริกาโน่', 'description' => 'กาแฟดำสุดคลาสสิก'],
                'category' => 'coffee',
                'prices' => ['MY' => 8.50, 'TH' => 65.00]
            ],
            [
                'sku' => 'COF-LAT',
                'en' => ['name' => 'Latte', 'description' => 'Coffee with steamed milk'],
                'th' => ['name' => 'ลาเต้', 'description' => 'กาแฟรสนม'],
                'category' => 'coffee',
                'prices' => ['MY' => 11.00, 'TH' => 85.00]
            ],
            [
                'sku' => 'FRP-CHO',
                'en' => ['name' => 'Choco Frappe', 'description' => 'Ice blended chocolate'],
                'th' => ['name' => 'ช็อกโกแลตแฟรปเป้', 'description' => 'ช็อกโกแลตปั่น'],
                'category' => 'frappe',
                'prices' => ['MY' => 13.50, 'TH' => 105.00]
            ],
            [
                'slug' => 'TEA-MAT',
                'en' => ['name' => 'Matcha Latte', 'description' => 'Premium green tea with milk'],
                'th' => ['name' => 'มัทฉะลาเต้', 'description' => 'ชาเขียวมัทฉะรสนม'],
                'category' => 'tea',
                'prices' => ['MY' => 12.00, 'TH' => 95.00]
            ]
        ];

        foreach ($productsData as $data) {
            $product = Product::create([
                'sku' => $data['sku'] ?? 'SKU-' . uniqid(),
                'is_active' => true,
                'en' => $data['en'],
                'th' => $data['th']
            ]);

            $product->categories()->attach($categoryModels[$data['category']]->id);

            // Add image for each product (Check assets/products/SKU.png first)
            $product->images()->create([
                'path' => $this->seedImage("products/{$product->sku}.png", "products/{$product->sku}.png"),
                'is_primary' => true
            ]);

            // Prices
            ProductPrice::create(['product_id' => $product->id, 'country_id' => $malaysia->id, 'price' => $data['prices']['MY'], 'is_available' => true]);
            ProductPrice::create(['product_id' => $product->id, 'country_id' => $thailand->id, 'price' => $data['prices']['TH'], 'is_available' => true]);
        }

        // 6. Tags
        $vegan = Tag::create([
            'slug' => 'vegan',
            'en' => ['name' => 'Vegan'],
            'th' => ['name' => 'วีแกน']
        ]);
        Product::first()->tags()->attach($vegan->id);

        // 7. Voucher
        Voucher::create([
            'country_id' => $malaysia->id,
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10,
            'min_spend' => 20.00,
            'en' => ['name' => 'Welcome Discount', 'description' => '10% off for your first order'],
            'th' => ['name' => 'ส่วนลดต้อนรับ', 'description' => 'ลด 10% สำหรับการสั่งซื้อครั้งแรก'],
            'starts_at' => now(),
            'expires_at' => now()->addMonths(1)
        ]);

        // 8. User
        \App\Models\User::factory()->create([
            'name' => 'Assessment User',
            'email' => 'user@example.com',
            'password' => bcrypt('password')
        ]);

        // 9. Modifiers
        $sugarGroup = ModifierGroup::create([
            'min_selections' => 1,
            'max_selections' => 1,
            'en' => ['name' => 'Sweetness Level'],
            'th' => ['name' => 'ระดับความหวาน']
        ]);
        $sugarGroup->modifiers()->createMany([
            ['price_adjustment' => 0.00, 'en' => ['name' => 'Normal Sweet'], 'th' => ['name' => 'หวานปกติ']],
            ['price_adjustment' => 0.00, 'en' => ['name' => 'Less Sweet'], 'th' => ['name' => 'หวานน้อย']],
        ]);

        Product::all()->each(function ($p) use ($sugarGroup) {
            $p->modifierGroups()->attach($sugarGroup->id);
        });

        // 11. Availability
        OutletProductAvailability::create([
            'outlet_id' => $klcc->id,
            'product_id' => Product::first()->id,
            'is_available' => false
        ]);

        // 12. Filament Admin
        Admin::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ]);
    }

    /**
     * Helper to seed images from assets or fallback to fake.
     */
    private function seedImage($source, $target)
    {
        $sourcePath = database_path('seeders/assets/' . $source);

        if (File::exists($sourcePath)) {
            Storage::disk('public')->put($target, File::get($sourcePath));
            return $target;
        }

        // Fallback to fake if asset not found
        $fake = UploadedFile::fake()->image(basename($target), 640, 480);
        return $fake->storeAs(dirname($target), basename($target), 'public');
    }
}
