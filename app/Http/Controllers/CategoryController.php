<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Category::class, 'category');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'name');
        $sort_direction = $request->input('sort_direction', 'asc');
        
        $categories = Category::when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('code'), fn($q) => $q->where('code', 'LIKE', '%' . $request->code . '%'))
            ->when($request->filled('type'), fn($q) => $q->where('type', $request->type))
            ->orderBy($sort, $sort_direction)
            ->paginate(30);

        return Inertia::render('Category/Index', [
            'categories' => $categories,
            'types' => Category::TYPES,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Form/Create', [
            'form_input_groups' => Category::formInputGroups(),
            'record_type' => 'Category',
            'submit_route' => route('category.store'),
            'cancel_route' => route('category.index'),
            'form_data' => [
                'types' => Category::TYPES,
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Categories',
                    'href' => route('category.index')
                ]
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'name' => 'required|string|max:255|unique:'.Category::class,
            'type' => 'required',
            'code' => 'required|string|max:255|unique:'.Category::class,
        ]);
        
        Category::create([
            'name' => $request->name,
            'type' => $request->type,
            'code' => $request->code,
        ]);
        
        return to_route('category.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return Inertia::render('Category/Show', [
            'category' => $category->load('students:id,first_name,last_name,student_number,category_id', 'staff:id,first_name,last_name,category_id'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return Inertia::render('Form/Edit', [
            'item' => $category,
            'form_input_groups' => Category::formInputGroups(),
            'record_type' => 'Category',
            'submit_route' => route('category.update', $category->id),
            'cancel_route' => route('category.index'),
            'form_data' => [
                'types' => Category::TYPES,
            ],
            'breadcrumbs' => [
                [
                    'label' => 'Categories',
                    'href' => route('category.index')
                ],
                [
                    'label' => $category->name,
                    'href' => route('category.show', $category->id)
                ],
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
            'type' => 'required',
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
        ]);
        
        $category->update([
            'name' => $request->name,
            'type' => $request->type,
            'code' => $request->code,
        ]);

        return to_route('category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Category $category)
    {
        $name = $category->name;
        
        $category->delete();

        $request->session()->flash('success', "Category {$name} was deleted");

        return to_route('category.index');
    }
}
