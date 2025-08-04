<?php

namespace App\Dtos\Category;

use App\Models\Category;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Database\Eloquent\Collection;

class CategoryListResponseDto implements Responsable
{
    public function __construct(
        public Collection $categories,
    ) {}

    public function toResponse($request)
    {
        return response()->json(
            $this->categories->map(fn($category) => [
                'id' => $category->id,
                'name' => $category->name,
                'is_active' => $category->is_active,
            ])->toArray()
        );
    }
}
