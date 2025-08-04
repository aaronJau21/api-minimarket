<?php

namespace App\Services\Category;

use App\Dtos\Category\CategoryDto;
use App\Dtos\Category\CategoryListResponseDto;
use App\Exceptions\BadRequestException;
use App\Exceptions\InternalServerErrorException;
use App\Exceptions\NotFoundException;
use App\Interface\IRepository\Category\ICategoryRepository;
use App\Interface\IServices\Category\ICategoryService;

class CategoryService implements ICategoryService
{
    public function __construct(private ICategoryRepository $icategory_repository) {}

    public function createCategory(CategoryDto $dto)
    {

        $categoryExists = $this->icategory_repository->findByName($dto->name);

        if ($categoryExists) {
            throw new BadRequestException('La categoria ya existe');
        }
        try {
            $category = $this->icategory_repository->createCategory($dto);

            return $category;
        } catch (\Exception $ex) {
            throw new InternalServerErrorException($ex->getMessage());
        }
    }

    public function listCategories()
    {
        try {
            $categories = $this->icategory_repository->listCategories();
            return new CategoryListResponseDto($categories);
        } catch (\Exception $ex) {
            throw new InternalServerErrorException($ex->getMessage());
        }
    }

    public function changeCategoryStatus(int $id)
    {

        $category = $this->icategory_repository->findById($id);
        if (!$category) {
            throw new NotFoundException('La categoria no existe');
        }

        try {
            $category = $this->icategory_repository->changeCategoryStatus($id);
            return $category;
        } catch (\Exception $ex) {
            throw new InternalServerErrorException($ex->getMessage());
        }
    }
}
