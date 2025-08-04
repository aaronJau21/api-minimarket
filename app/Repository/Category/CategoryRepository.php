<?php

namespace App\Repository\Category;

use App\Dtos\Category\CategoryDto;
use App\Interface\IRepository\Category\ICategoryRepository;
use App\Models\Category;

class CategoryRepository implements ICategoryRepository
{
    public function findByName(string $name): ?Category
    {
        // dd($name);
        return Category::where('name', $name)->first();
    }

    public function findById(int $id): ?Category
    {
        return Category::find($id);
    }

    public function createCategory(CategoryDto $data): Category
    {
        $category = new Category();
        $category->name = $data->name;
        $category->save();

        return $category;
    }

    public function listCategories()
    {
        return Category::orderBy('id', 'desc')->get();
    }

    public function changeCategoryStatus(int $id): Category
    {
        $category = Category::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        return $category;
    }
}
