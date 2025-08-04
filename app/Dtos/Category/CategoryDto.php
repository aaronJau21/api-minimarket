<?php

namespace App\Dtos\Category;

class CategoryDto
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $name,
        public bool $is_active
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'],
            is_active: $data['is_active']
        );
    }
}
