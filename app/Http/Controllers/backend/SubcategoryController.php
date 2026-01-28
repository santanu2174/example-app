<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SubcategoryService;
use App\Services\CategoryService;
use App\Http\Requests\SubcategoryRequest;

class SubcategoryController extends Controller
{
    protected $subcategoryService;
    protected $categoryService;

    public function __construct(SubcategoryService $subcategoryService, CategoryService $categoryService)
    {
        $this->subcategoryService = $subcategoryService;
        $this->categoryService = $categoryService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subcategories = $this->subcategoryService->getAllSubcategories();
        return view('backned.admin.subcategory.index',compact('subcategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = $this->categoryService->getAllCategories();
        return view('backned.admin.subcategory.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubcategoryRequest $request)
    {
        $this->subcategoryService->saveSubcategory($request->validated());

        $notification = array(
            'message' => 'SubCategory Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.subcategory.index')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $subcategory = $this->subcategoryService->getSubcategoryById($id);
        $categories = $this->categoryService->getAllCategories();
        return view('backned.admin.subcategory.edit', compact('subcategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubcategoryRequest $request, string $id)
    {
        $this->subcategoryService->updateSubcategory($id, $request->validated());

        $notification = array(
            'message' => 'SubCategory Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.subcategory.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->subcategoryService->deleteSubcategory($id);

        $notification = array(
            'message' => 'SubCategory Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
