<?php

declare(strict_types=1);

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'placement']);

        return view('panel.categories.index', [
            'categories' => $this->categoryService->paginateFiltered($filters),
            'filters' => $filters,
            'kpis' => [
                'total' => Category::query()->count(),
                'header' => Category::query()->where('is_featured_nav', true)->count(),
                'sidebar' => Category::query()->where('show_in_sidebar', true)->count(),
                'active' => Category::query()->where('is_active', true)->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:300'],
            'color' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured_nav' => ['nullable', 'boolean'],
            'show_in_sidebar' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->categoryService->create($data);

        return back()->with('success', 'Category created successfully.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:300'],
            'color' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured_nav' => ['nullable', 'boolean'],
            'show_in_sidebar' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->categoryService->update($category, $data);

        return back()->with('success', 'Category updated successfully.');
    }

    public function toggle(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'field' => ['required', 'in:is_featured_nav,show_in_sidebar,is_active'],
        ]);

        $this->categoryService->toggleFlag($category, $data['field']);

        return back()->with('success', "Display placement updated for \"{$category->name}\".");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if (! $this->categoryService->delete($category)) {
            return back()->with('error', 'Cannot delete a category that has articles.');
        }

        return back()->with('success', 'Category deleted.');
    }
}
