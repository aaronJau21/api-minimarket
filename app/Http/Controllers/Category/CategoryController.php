<?php

namespace App\Http\Controllers\Category;

use App\Dtos\Category\CategoryDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryRequest;
use App\Interface\IServices\Category\ICategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(private ICategoryService $categoryService) {}


    public function create(CategoryRequest $request)
    {
        $data = $request->validated();
        $categoryDto = CategoryDto::fromRequest($data);
        return $this->categoryService->createCategory($categoryDto);
    }

    public function list()
    {
        return $this->categoryService->listCategories();
    }

    public function changeStatus(int $id)
    {
        return $this->categoryService->changeCategoryStatus($id);
    }
}
