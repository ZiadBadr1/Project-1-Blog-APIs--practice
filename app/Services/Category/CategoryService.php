<?php

namespace App\Services\Category;

use App\Models\Category;

class CategoryService
{
    public function getAll()
    {
        return Category::all();
    }

    public function getAllPaginated($count = 10)
    {
        return Category::paginate($count);
    }

    public function store($data)
    {
        return Category::create($data);
    }
    public function update($data, Category $category){
        return $category->update($data);
    }
    public function delete(Category $category){
        return $category->delete();
    }
}