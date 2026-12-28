<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Seed hierarchical site navigation menus (separate from blog_categories).
     */
    public function run(): void
    {
        if (Menu::query()->exists()) {
            return;
        }

        $items = [
            [
                'title' => 'خانه',
                'url' => '/',
                'order' => 0,
                'level' => '1',
                'strong' => null,
            ],
            [
                'title' => 'جالیزان پرو',
                'url' => '/jalizan-pro',
                'order' => 1,
                'level' => '1',
                'strong' => 'bold',
                'children' => [
                    [
                        'title' => 'معرفی جالیزان پرو',
                        'url' => '/jalizan-pro',
                        'order' => 0,
                        'level' => '2',
                    ],
                    [
                        'title' => 'درخواست دمو',
                        'url' => '/jalizan-pro/demo_request',
                        'order' => 1,
                        'level' => '2',
                    ],
                ],
            ],
            [
                'title' => 'هواشناسی جالیزان',
                'url' => '/jalizan_weather',
                'order' => 2,
                'level' => '1',
                'strong' => null,
            ],
            [
                'title' => 'فروشگاه',
                'url' => 'https://www.jaliket.com',
                'order' => 3,
                'level' => '1',
                'strong' => null,
            ],
            [
                'title' => 'مجله جالیزان',
                'url' => '/mag',
                'order' => 4,
                'level' => '1',
                'strong' => 'bold',
            ],
            [
                'title' => 'درباره ما',
                'url' => '/about',
                'order' => 5,
                'level' => '1',
                'strong' => null,
            ],
            [
                'title' => 'تماس با ما',
                'url' => '/contact',
                'order' => 6,
                'level' => '1',
                'strong' => null,
            ],
        ];

        foreach ($items as $item) {
            Menu::create($item);
        }
    }
}
