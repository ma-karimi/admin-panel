<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:menu.create|menu.edit|menu.delete')->only('index');
        $this->middleware('permission:menu.create')->only('store');
        $this->middleware('permission:menu.edit')->only(['update', 'sync']);
        $this->middleware('permission:menu.delete')->only('destroy');
    }
    public function index(): View
    {
        $menus = $this->buildTreePayload();

        return view('admin.menu.index', compact('menus'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:menus,title'],
            'to' => ['required', 'string', 'max:500'],
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'level' => ['nullable', 'string', 'max:50'],
            'strong' => ['nullable', 'string', 'max:50'],
            'order' => ['nullable', 'integer'],
        ]);

        $menu = new Menu([
            'title' => $validated['name'],
            'url' => Menu::normalizeUrl($validated['to']),
            'level' => empty($validated['parent_id']) ? ($validated['level'] ?? '1') : null,
            'strong' => empty($validated['parent_id']) ? ($validated['strong'] ?: null) : null,
            'order' => $validated['order'] ?? null,
        ]);

        if (! empty($validated['parent_id'])) {
            $parent = Menu::findOrFail($validated['parent_id']);
            $menu->appendToNode($parent)->save();
        } else {
            $menu->saveAsRoot();
        }

        return response()->json([
            'data' => $menu->fresh()->toApiArray(),
            'menus' => $this->buildTreePayload(),
            'message' => 'آیتم منو ایجاد شد.',
        ], 201);
    }

    public function update(Request $request, Menu $menu): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('menus', 'title')->ignore($menu->id)],
            'to' => ['sometimes', 'required', 'string', 'max:500'],
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'level' => ['nullable', 'string', 'max:50'],
            'strong' => ['nullable', 'string', 'max:50'],
            'order' => ['nullable', 'integer'],
        ]);

        if (array_key_exists('parent_id', $validated) && (int) $validated['parent_id'] === $menu->id) {
            throw ValidationException::withMessages([
                'parent_id' => ['یک آیتم نمی‌تواند والد خودش باشد.'],
            ]);
        }

        $isRoot = $menu->parent_id === null;

        $menu->update([
            'title' => $validated['name'] ?? $menu->title,
            'url' => isset($validated['to']) ? Menu::normalizeUrl($validated['to']) : $menu->url,
            'level' => $isRoot ? ($validated['level'] ?? $menu->level) : null,
            'strong' => $isRoot ? (($validated['strong'] ?? null) ?: null) : null,
            'order' => $validated['order'] ?? $menu->order,
        ]);

        return response()->json([
            'data' => $menu->fresh()->toApiArray(),
            'menus' => $this->buildTreePayload(),
            'message' => 'آیتم منو بروزرسانی شد.',
        ]);
    }

    public function destroy(Menu $menu): JsonResponse
    {
        $menu->delete();

        return response()->json([
            'menus' => $this->buildTreePayload(),
            'message' => 'آیتم منو حذف شد.',
        ]);
    }

    public function sync(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'menu_items' => ['required', 'array'],
        ]);

        $items = $validated['menu_items'];
        $seenNames = [];
        $this->assertValidMenuTree($items, $seenNames);

        DB::transaction(function () use ($items) {
            $this->syncNodes($items, null);
        });

        return response()->json([
            'menus' => $this->buildTreePayload(),
            'message' => 'ترتیب و ساختار منو با موفقیت ذخیره شد.',
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function buildTreePayload(): array
    {
        return Menu::query()
            ->whereIsRoot()
            ->orderBy('order')
            ->orderBy('_lft')
            ->with([
                'children' => fn ($q) => $q->orderBy('order')->orderBy('_lft'),
                'children.children' => fn ($q) => $q->orderBy('order')->orderBy('_lft'),
            ])
            ->get()
            ->map(fn (Menu $menu) => $menu->toApiArray())
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @param  array<string, bool>  $seenNames
     */
    protected function assertValidMenuTree(array $items, array &$seenNames): void
    {
        foreach ($items as $item) {
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                throw ValidationException::withMessages([
                    'menu_items' => ['نام تمامی آیتم‌های منو الزامی است.'],
                ]);
            }

            $key = mb_strtolower($name, 'UTF-8');
            if (isset($seenNames[$key])) {
                throw ValidationException::withMessages([
                    'menu_items' => ["نام آیتم «{$name}» تکراری است."],
                ]);
            }
            $seenNames[$key] = true;

            if (! empty($item['children']) && is_array($item['children'])) {
                $this->assertValidMenuTree($item['children'], $seenNames);
            }
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    protected function syncNodes(array $items, ?Menu $parent): void
    {
        foreach (array_values($items) as $index => $item) {
            $id = $item['id'] ?? null;
            if (! $id) {
                continue;
            }

            $node = Menu::find($id);
            if (! $node) {
                continue;
            }

            $node->title = (string) ($item['name'] ?? $node->title);
            $node->url = Menu::normalizeUrl((string) ($item['to'] ?? $node->url ?? '#'));
            $node->order = $index + 1;

            if ($parent === null) {
                $node->level = $item['level'] ?? $node->level ?? '1';
                $node->strong = ($item['strong'] ?? null) ?: null;
                $node->saveAsRoot();
            } else {
                $node->level = null;
                $node->strong = null;
                $node->appendToNode($parent)->save();
            }

            if (! empty($item['children']) && is_array($item['children'])) {
                $this->syncNodes($item['children'], $node->fresh());
            }
        }
    }
}
