<?php

namespace App\Interface\IServices\Category;

use App\Dtos\Category\CategoryDto;

interface ICategoryService
{
    public function createCategory(CategoryDto $dto);
    public function listCategories();
    public function changeCategoryStatus(int $id);
}
