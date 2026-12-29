<?php

namespace Database\Seeders;

use App\Models\BaseProduct;
use App\Models\Design;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'TALAL Fantasy Classic Tee (Teal)',
                'slug' => 'tshirt-teal',
                'category' => 'tshirt',
                'base_price' => 149.00,
                'base_image' => 'images/products/tshirt-teal.png',
                'print_area' => ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 10],
                    ['size' => 'M', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                    ['size' => 'L', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Manga Heavy Tee (White)',
                'slug' => 'tshirt-white',
                'category' => 'tshirt',
                'base_price' => 139.00,
                'base_image' => 'images/products/tshirt-white.png',
                'print_area' => ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 10],
                    ['size' => 'M', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 15],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 15],
                ],
            ],
            [
                'name' => 'Shinobi Oversized Hoodie (Red)',
                'slug' => 'hoodie-red',
                'category' => 'hoodie',
                'base_price' => 299.00,
                'base_image' => 'images/products/hoodie-red.png',
                'print_area' => ['top' => 31, 'left' => 34, 'width' => 32, 'height' => 30],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 20],
                    ['size' => 'M', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                ],
            ],
            [
                'name' => 'Webtoon Canvas Tote',
                'slug' => 'tote-bag',
                'category' => 'tote',
                'base_price' => 99.00,
                'base_image' => 'images/products/tote.png',
                'print_area' => ['top' => 38, 'left' => 30, 'width' => 40, 'height' => 38],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Natural', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Studio Ceramic Mug',
                'slug' => 'comic-mug',
                'category' => 'mug',
                'base_price' => 79.00,
                'base_image' => 'images/products/mug.png',
                'print_area' => ['top' => 34, 'left' => 28, 'width' => 40, 'height' => 36],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Paper White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Teal Rim', 'color_hex' => '#27B5B0', 'price_adjustment' => 15],
                ],
            ],
            [
                'name' => 'A3 Ink Art Poster',
                'slug' => 'art-poster',
                'category' => 'poster',
                'base_price' => 89.00,
                'base_image' => 'images/products/poster.png',
                'print_area' => ['top' => 12, 'left' => 16, 'width' => 68, 'height' => 76],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Matte White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Matte White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 30],
                ],
            ],
            [
                'name' => 'Street Ink Cap',
                'slug' => 'street-cap',
                'category' => 'cap',
                'base_price' => 119.00,
                'base_image' => 'images/products/cap.png',
                'print_area' => ['top' => 32, 'left' => 34, 'width' => 32, 'height' => 26],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Ink Black Oversized Tee',
                'slug' => 'tshirt-black',
                'category' => 'tshirt',
                'base_price' => 159.00,
                'base_image' => 'images/products/tshirt-black.png',
                'print_area' => ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Teal Boxy Street Hoodie',
                'slug' => 'hoodie-teal',
                'category' => 'hoodie',
                'base_price' => 299.00,
                'base_image' => 'images/products/hoodie-teal.png',
                'print_area' => ['top' => 31, 'left' => 34, 'width' => 32, 'height' => 30],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 20],
                ],
            ],
            [
                'name' => 'Mustard Graphic Tee',
                'slug' => 'tshirt-yellow',
                'category' => 'tshirt',
                'base_price' => 145.00,
                'base_image' => 'images/products/tshirt-yellow.png',
                'print_area' => ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Heavyweight Black Tote',
                'slug' => 'tote-black',
                'category' => 'tote',
                'base_price' => 109.00,
                'base_image' => 'images/products/tote-black.png',
                'print_area' => ['top' => 38, 'left' => 30, 'width' => 40, 'height' => 38],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                ],
            ],
            [
                'name' => 'Shadow Pullover Hoodie',
                'slug' => 'hoodie-black',
                'category' => 'hoodie',
                'base_price' => 319.00,
                'base_image' => 'images/products/hoodie-black.png',
                'print_area' => ['top' => 31, 'left' => 34, 'width' => 32, 'height' => 30],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 20],
                ],
            ],
            [
                'name' => 'Anime Crew Socks',
                'slug' => 'anime-socks',
                'category' => 'socks',
                'base_price' => 69.00,
                'base_image' => 'images/products/socks-white.png',
                'print_area' => ['top' => 26, 'left' => 34, 'width' => 24, 'height' => 36],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 5],
                    ['size' => 'L', 'color_name' => 'Black', 'color_hex' => '#111111', 'price_adjustment' => 5],
                ],
            ],
            [
                'name' => 'Studio Bucket Hat',
                'slug' => 'bucket-hat',
                'category' => 'hat',
                'base_price' => 129.00,
                'base_image' => 'images/products/hat-teal.png',
                'print_area' => ['top' => 24, 'left' => 34, 'width' => 32, 'height' => 20],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 10],
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'High-Top Ink Sneakers',
                'slug' => 'ink-sneakers',
                'category' => 'shoes',
                'base_price' => 449.00,
                'base_image' => 'images/products/shoes-white.png',
                'print_area' => ['top' => 46, 'left' => 28, 'width' => 38, 'height' => 20],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 20],
                    ['size' => 'XL', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 20],
                ],
            ],
            [
                'name' => 'Bavette Médicale Custom',
                'slug' => 'bavette-medicale',
                'category' => 'mask',
                'base_price' => 39.00,
                'base_image' => 'images/products/mask-teal.png',
                'print_area' => ['top' => 36, 'left' => 32, 'width' => 36, 'height' => 28],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Medical Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Paper White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 5],
                ],
            ],
            [
                'name' => 'Snap-On Phone Case',
                'slug' => 'phone-case',
                'category' => 'phone-case',
                'base_price' => 95.00,
                'base_image' => 'images/products/phone-case-red.png',
                'print_area' => ['top' => 42, 'left' => 30, 'width' => 40, 'height' => 38],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Manga Throw Pillow',
                'slug' => 'throw-pillow',
                'category' => 'pillow',
                'base_price' => 139.00,
                'base_image' => 'images/products/pillow-yellow.png',
                'print_area' => ['top' => 28, 'left' => 28, 'width' => 44, 'height' => 44],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Paper White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 20],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 20],
                ],
            ],
            [
                'name' => 'Padded Laptop Sleeve',
                'slug' => 'laptop-sleeve',
                'category' => 'laptop-sleeve',
                'base_price' => 169.00,
                'base_image' => 'images/products/laptop-sleeve-black.png',
                'print_area' => ['top' => 38, 'left' => 26, 'width' => 48, 'height' => 30],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 15],
                ],
            ],
            [
                'name' => 'Vinyl Die-Cut Sticker',
                'slug' => 'die-cut-sticker',
                'category' => 'sticker',
                'base_price' => 25.00,
                'base_image' => 'images/products/sticker-yellow.png',
                'print_area' => ['top' => 30, 'left' => 30, 'width' => 40, 'height' => 40],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 5],
                    ['size' => 'L', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Insulated Water Bottle',
                'slug' => 'water-bottle',
                'category' => 'bottle',
                'base_price' => 129.00,
                'base_image' => 'images/products/bottle-teal.png',
                'print_area' => ['top' => 42, 'left' => 38, 'width' => 24, 'height' => 36],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Artist Studio Apron',
                'slug' => 'studio-apron',
                'category' => 'apron',
                'base_price' => 149.00,
                'base_image' => 'images/products/apron-red.png',
                'print_area' => ['top' => 32, 'left' => 36, 'width' => 28, 'height' => 24],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Paper White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 10],
                    ['size' => 'One Size', 'color_name' => 'Matcha Green', 'color_hex' => '#52B788', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Heavyweight Crewneck Sweatshirt',
                'slug' => 'crewneck-sweatshirt',
                'category' => 'sweatshirt',
                'base_price' => 259.00,
                'base_image' => 'images/products/sweatshirt-navy.png',
                'print_area' => ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 32],
                'is_active' => true,
                'is_featured' => true,
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 0],
                    ['size' => 'XL', 'color_name' => 'Coral', 'color_hex' => '#FF7B7B', 'price_adjustment' => 15],
                    ['size' => 'M', 'color_name' => 'Lavender', 'color_hex' => '#B8A1D9', 'price_adjustment' => 10],
                    ['size' => 'L', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                ],
            ],
            [
                'name' => 'Street Coach Jacket',
                'slug' => 'coach-jacket',
                'category' => 'jacket',
                'base_price' => 389.00,
                'base_image' => 'images/products/jacket-black.png',
                'print_area' => ['top' => 30, 'left' => 36, 'width' => 28, 'height' => 28],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 15],
                    ['size' => 'XL', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 20],
                ],
            ],
            [
                'name' => 'Canvas Daily Backpack',
                'slug' => 'canvas-backpack',
                'category' => 'backpack',
                'base_price' => 279.00,
                'base_image' => 'images/products/backpack-sage.png',
                'print_area' => ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 28],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 10],
                    ['size' => 'One Size', 'color_name' => 'Sunset Orange', 'color_hex' => '#F77F00', 'price_adjustment' => 10],
                    ['size' => 'One Size', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Knit Studio Beanie',
                'slug' => 'knit-beanie',
                'category' => 'beanie',
                'base_price' => 89.00,
                'base_image' => 'images/products/beanie-orange.png',
                'print_area' => ['top' => 42, 'left' => 36, 'width' => 28, 'height' => 22],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Sunset Orange', 'color_hex' => '#F77F00', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 5],
                    ['size' => 'One Size', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 5],
                ],
            ],
            [
                'name' => 'Spiral Manga Sketchbook',
                'slug' => 'spiral-notebook',
                'category' => 'notebook',
                'base_price' => 59.00,
                'base_image' => 'images/products/notebook-sky.png',
                'print_area' => ['top' => 26, 'left' => 34, 'width' => 38, 'height' => 44],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 0],
                    ['size' => 'M', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Paper White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 15],
                    ['size' => 'L', 'color_name' => 'Lavender', 'color_hex' => '#B8A1D9', 'price_adjustment' => 15],
                ],
            ],
            [
                'name' => 'XL Anime Desk Mat',
                'slug' => 'desk-mat',
                'category' => 'mousepad',
                'base_price' => 119.00,
                'base_image' => 'images/products/mousepad-navy.png',
                'print_area' => ['top' => 34, 'left' => 20, 'width' => 60, 'height' => 34],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                    ['size' => 'L', 'color_name' => 'Ink Black', 'color_hex' => '#111111', 'price_adjustment' => 25],
                    ['size' => 'L', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 25],
                    ['size' => 'M', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 10],
                ],
            ],
            [
                'name' => 'Ceramic Drink Coaster',
                'slug' => 'ceramic-coaster',
                'category' => 'coaster',
                'base_price' => 35.00,
                'base_image' => 'images/products/coaster-pink.png',
                'print_area' => ['top' => 26, 'left' => 26, 'width' => 48, 'height' => 48],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Paper White', 'color_hex' => '#FFFDF7', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                ],
            ],
            [
                'name' => 'Acrylic Charm Keychain',
                'slug' => 'acrylic-keychain',
                'category' => 'keychain',
                'base_price' => 29.00,
                'base_image' => 'images/products/keychain-lavender.png',
                'print_area' => ['top' => 44, 'left' => 32, 'width' => 36, 'height' => 32],
                'is_active' => true,
                'is_featured' => false,
                'variants' => [
                    ['size' => 'One Size', 'color_name' => 'Lavender', 'color_hex' => '#B8A1D9', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Coral', 'color_hex' => '#FF7B7B', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 0],
                    ['size' => 'One Size', 'color_name' => 'Matcha Green', 'color_hex' => '#52B788', 'price_adjustment' => 0],
                ],
            ],
        ];

        foreach ($products as $data) {
            $variants = $data['variants'];
            unset($data['variants']);

            $product = BaseProduct::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            foreach ($variants as $variant) {
                ProductVariant::updateOrCreate(
                    [
                        'base_product_id' => $product->id,
                        'size' => $variant['size'],
                        'color_name' => $variant['color_name'],
                    ],
                    [
                        'color_hex' => $variant['color_hex'],
                        'price_adjustment' => $variant['price_adjustment'],
                        'is_available' => true,
                    ]
                );
            }
        }

        // Extra studio colors added across popular products
        $extraColorsBySlug = [
            'tshirt-teal' => [
                ['size' => 'M', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                ['size' => 'M', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 0],
                ['size' => 'M', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 10],
                ['size' => 'M', 'color_name' => 'Sunset Orange', 'color_hex' => '#F77F00', 'price_adjustment' => 10],
            ],
            'tshirt-white' => [
                ['size' => 'M', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 10],
                ['size' => 'M', 'color_name' => 'Lavender', 'color_hex' => '#B8A1D9', 'price_adjustment' => 10],
                ['size' => 'M', 'color_name' => 'Coral', 'color_hex' => '#FF7B7B', 'price_adjustment' => 10],
            ],
            'tshirt-black' => [
                ['size' => 'M', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                ['size' => 'M', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 10],
                ['size' => 'M', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 10],
            ],
            'hoodie-red' => [
                ['size' => 'M', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                ['size' => 'M', 'color_name' => 'Lavender', 'color_hex' => '#B8A1D9', 'price_adjustment' => 15],
                ['size' => 'M', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 15],
            ],
            'hoodie-teal' => [
                ['size' => 'M', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 0],
                ['size' => 'M', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 15],
                ['size' => 'M', 'color_name' => 'Sunset Orange', 'color_hex' => '#F77F00', 'price_adjustment' => 15],
            ],
            'tote-bag' => [
                ['size' => 'One Size', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 10],
                ['size' => 'One Size', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 10],
                ['size' => 'One Size', 'color_name' => 'Coral', 'color_hex' => '#FF7B7B', 'price_adjustment' => 10],
                ['size' => 'One Size', 'color_name' => 'Lavender', 'color_hex' => '#B8A1D9', 'price_adjustment' => 10],
            ],
            'comic-mug' => [
                ['size' => 'One Size', 'color_name' => 'Crimson Red', 'color_hex' => '#E53E2E', 'price_adjustment' => 10],
                ['size' => 'One Size', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 10],
                ['size' => 'One Size', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 10],
            ],
            'street-cap' => [
                ['size' => 'One Size', 'color_name' => 'Navy', 'color_hex' => '#1D3557', 'price_adjustment' => 0],
                ['size' => 'One Size', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 10],
                ['size' => 'One Size', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 10],
            ],
            'anime-socks' => [
                ['size' => 'M', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 5],
                ['size' => 'M', 'color_name' => 'Sunset Orange', 'color_hex' => '#F77F00', 'price_adjustment' => 5],
                ['size' => 'M', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 5],
            ],
            'bucket-hat' => [
                ['size' => 'One Size', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 5],
                ['size' => 'One Size', 'color_name' => 'Lavender', 'color_hex' => '#B8A1D9', 'price_adjustment' => 5],
                ['size' => 'One Size', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 5],
            ],
            'ink-sneakers' => [
                ['size' => 'M', 'color_name' => 'Teal', 'color_hex' => '#27B5B0', 'price_adjustment' => 15],
                ['size' => 'M', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 15],
                ['size' => 'M', 'color_name' => 'Warm Yellow', 'color_hex' => '#FFD166', 'price_adjustment' => 15],
            ],
            'bavette-medicale' => [
                ['size' => 'One Size', 'color_name' => 'Sky Blue', 'color_hex' => '#4EA8DE', 'price_adjustment' => 0],
                ['size' => 'One Size', 'color_name' => 'Sakura Pink', 'color_hex' => '#F48FB1', 'price_adjustment' => 5],
                ['size' => 'One Size', 'color_name' => 'Sage Green', 'color_hex' => '#52B788', 'price_adjustment' => 5],
            ],
        ];

        foreach ($extraColorsBySlug as $slug => $extras) {
            $product = BaseProduct::where('slug', $slug)->first();
            if (! $product) {
                continue;
            }
            foreach ($extras as $variant) {
                ProductVariant::updateOrCreate(
                    [
                        'base_product_id' => $product->id,
                        'size' => $variant['size'],
                        'color_name' => $variant['color_name'],
                    ],
                    [
                        'color_hex' => $variant['color_hex'],
                        'price_adjustment' => $variant['price_adjustment'],
                        'is_available' => true,
                    ]
                );
            }
        }

        $designs = [
            [
                'title' => 'Crimson Ronin Emblem',
                'artist_name' => 'Kaito Ink',
                'image_path' => 'images/designs/crimson-ronin.png',
                'is_public' => true,
                'approved' => true,
            ],
            [
                'title' => 'Teal Wave Spirit',
                'artist_name' => 'Mina Draws',
                'image_path' => 'images/designs/teal-wave.png',
                'is_public' => true,
                'approved' => true,
            ],
            [
                'title' => 'Onomatopoeia BOOM!',
                'artist_name' => 'TALAL Fantasy',
                'image_path' => 'images/designs/comic-boom.png',
                'is_public' => true,
                'approved' => true,
            ],
        ];

        foreach ($designs as $design) {
            Design::updateOrCreate(
                ['image_path' => $design['image_path']],
                $design
            );
        }
    }
}
