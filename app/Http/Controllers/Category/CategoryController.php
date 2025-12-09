<?php

namespace App\Http\Controllers\Category;

use App\Helper\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;

class CategoryController extends Controller
{
    private CategoryService $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = $this->categoryService->getAll();
        return ApiResponse::success(CategoryResource::collection($categories),'this is Categories',200);
    }

    public function indexPagination($count = 1)
    {
        $categories = $this->categoryService->getAllPaginated($count);
        return ApiResponse::success($categories,'this is Categories Paginated',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        $category = $this->categoryService->store($request->validated());
        return ApiResponse::success(new CategoryResource($category),'Category Created Successfully',201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return ApiResponse::success(new CategoryResource($category),'Category Showed Successfully',200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category)
    {
        $category = $this->categoryService->update($request->validated(),$category);
        return ApiResponse::success(new CategoryResource($category),'Category Updated Successfully',200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->categoryService->delete($category);
        return ApiResponse::success([],'Category Deleted Successfully',200);
    }
}
