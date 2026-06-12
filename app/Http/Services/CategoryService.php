<?php

namespace App\Http\Services;

use App\Models\Category;

class CategoryService
{
    // Implement category-related business logic here
    public function createCategory(array $data)
    {
        $category = Category::create($data);

        return $category;
    }

    public function getallCategories()
    {
        return Category::all();
    }

    public function getCategoriesById($id)
    {
        return Category::findOrFail($id);
    }

    public function updateCategory(Category $category, array $data)
    {
        $category->update($data);

        return $category;
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
    }
}
