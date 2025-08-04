<?php

namespace App\Interface\IRepository\Category;

use App\Dtos\Category\CategoryDto;
use App\Models\Category;

interface ICategoryRepository
{
    public function findByName(string $name): ?Category;
    public function findById(int $id): ?Category;

    public function createCategory(CategoryDto $data): Category;
    public function listCategories();
    public function changeCategoryStatus(int $id): Category;
}
