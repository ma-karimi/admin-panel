<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class MenuController extends Controller
{
    #[OA\Get(
        path: '/api/v2/menus',
        summary: 'Get hierarchical public site menus',
        tags: ['Menus'],
        responses: [
            new OA\Response(response: 200, description: 'Nested list of site menu items'),
        ]
    )]
    public function __invoke(): JsonResponse
    {
        $roots = Menu::query()
            ->whereIsRoot()
            ->orderBy('order')
            ->orderBy('_lft')
            ->with([
                'children' => fn ($q) => $q->orderBy('order')->orderBy('_lft'),
                'children.children' => fn ($q) => $q->orderBy('order')->orderBy('_lft'),
            ])
            ->get();

        return response()->json([
            'menus' => $roots->map(fn (Menu $menu) => $menu->toPublicArray())->values()->all(),
        ]);
    }
}
