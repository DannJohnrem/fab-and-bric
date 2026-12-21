<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the clothing catalog.
     */
    public function run(): void
    {
        foreach ($this->products() as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                $product,
            );
        }
    }

    /**
     * The starter catalog for the Fab & Bric admin.
     *
     * @return array<int, array<string, mixed>>
     */
    private function products(): array
    {
        return [
            [
                'name' => 'Essential Cotton Tee',
                'sku' => 'FB-TEE-1001',
                'description' => 'Midweight combed cotton tee with a relaxed fit, ribbed collar and reinforced shoulder seams.',
                'category' => 'T-Shirts',
                'price' => 899.00,
                'stock' => 42,
                'is_active' => true,
            ],
            [
                'name' => 'Oversized Boxy Tee',
                'sku' => 'FB-TEE-1002',
                'description' => 'Drop-shoulder boxy tee in heavyweight jersey with a garment-dyed finish.',
                'category' => 'T-Shirts',
                'price' => 1099.00,
                'stock' => 18,
                'is_active' => true,
            ],
            [
                'name' => 'Striped Pocket Tee',
                'sku' => 'FB-TEE-1003',
                'description' => 'Classic striped tee with a chest pocket and a soft, washed cotton hand feel.',
                'category' => 'T-Shirts',
                'price' => 999.00,
                'stock' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Heavyweight Pullover Hoodie',
                'sku' => 'FB-HOD-2001',
                'description' => 'Brushed-back fleece hoodie with a double-layer hood, kangaroo pocket and ribbed cuffs.',
                'category' => 'Hoodies',
                'price' => 2499.00,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Zip-Up Fleece Hoodie',
                'sku' => 'FB-HOD-2002',
                'description' => 'Full-zip fleece hoodie with a stand collar and zippered side pockets.',
                'category' => 'Hoodies',
                'price' => 2699.00,
                'stock' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Cropped Lounge Hoodie',
                'sku' => 'FB-HOD-2003',
                'description' => 'Cropped, relaxed hoodie in loopback cotton for everyday lounging.',
                'category' => 'Hoodies',
                'price' => 2199.00,
                'stock' => 0,
                'is_active' => false,
            ],
            [
                'name' => 'Denim Trucker Jacket',
                'sku' => 'FB-JKT-3001',
                'description' => 'Rigid selvedge denim trucker jacket with copper hardware and a classic four-pocket front.',
                'category' => 'Jackets',
                'price' => 3499.00,
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Nylon Windbreaker Jacket',
                'sku' => 'FB-JKT-3002',
                'description' => 'Lightweight water-resistant windbreaker with a packable hood and mesh lining.',
                'category' => 'Jackets',
                'price' => 2999.00,
                'stock' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Quilted Puffer Jacket',
                'sku' => 'FB-JKT-3003',
                'description' => 'Diamond-quilted puffer jacket with recycled fill and a high funnel neck.',
                'category' => 'Jackets',
                'price' => 4599.00,
                'stock' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Straight-Leg Selvedge Jeans',
                'sku' => 'FB-DNM-4001',
                'description' => 'Straight-leg jeans in raw 13oz selvedge denim with a button fly.',
                'category' => 'Denim',
                'price' => 3199.00,
                'stock' => 22,
                'is_active' => true,
            ],
            [
                'name' => 'Relaxed Carpenter Jeans',
                'sku' => 'FB-DNM-4002',
                'description' => 'Relaxed carpenter jeans with a hammer loop and utility pockets.',
                'category' => 'Denim',
                'price' => 2899.00,
                'stock' => 14,
                'is_active' => true,
            ],
            [
                'name' => 'Baggy Wide-Leg Jeans',
                'sku' => 'FB-DNM-4003',
                'description' => 'Baggy wide-leg jeans in a faded vintage wash with a mid rise.',
                'category' => 'Denim',
                'price' => 2999.00,
                'stock' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'Fleece Drawstring Shorts',
                'sku' => 'FB-SHT-5001',
                'description' => 'Soft fleece shorts with an elastic drawstring waist and side seam pockets.',
                'category' => 'Shorts',
                'price' => 1299.00,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Cargo Utility Shorts',
                'sku' => 'FB-SHT-5002',
                'description' => 'Cotton ripstop cargo shorts with bellow pockets and a webbing belt.',
                'category' => 'Shorts',
                'price' => 1599.00,
                'stock' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'Canvas Tote Bag',
                'sku' => 'FB-ACC-6001',
                'description' => 'Heavy canvas tote bag with an interior slip pocket and reinforced handles.',
                'category' => 'Accessories',
                'price' => 799.00,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Ribbed Beanie',
                'sku' => 'FB-ACC-6002',
                'description' => 'Fine ribbed knit beanie with a folded cuff and a woven brand label.',
                'category' => 'Accessories',
                'price' => 599.00,
                'stock' => 35,
                'is_active' => true,
            ],
            [
                'name' => 'Leather Belt',
                'sku' => 'FB-ACC-6003',
                'description' => 'Full-grain leather belt with a brushed brass buckle and hand-finished edges.',
                'category' => 'Accessories',
                'price' => 1299.00,
                'stock' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Everyday Crew Socks (3-Pack)',
                'sku' => 'FB-ACC-6004',
                'description' => 'Three pairs of cushioned crew socks in combed cotton with a ribbed cuff.',
                'category' => 'Accessories',
                'price' => 499.00,
                'stock' => 90,
                'is_active' => true,
            ],
            [
                'name' => 'Canvas Low-Top Sneakers',
                'sku' => 'FB-FTW-7001',
                'description' => 'Low-top canvas sneakers with a vulcanized rubber sole and cotton laces.',
                'category' => 'Footwear',
                'price' => 3299.00,
                'stock' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'Trail Running Shoes',
                'sku' => 'FB-FTW-7002',
                'description' => 'Lightweight trail running shoes with a lugged outsole and breathable mesh upper.',
                'category' => 'Footwear',
                'price' => 4299.00,
                'stock' => 0,
                'is_active' => false,
            ],
        ];
    }
}
