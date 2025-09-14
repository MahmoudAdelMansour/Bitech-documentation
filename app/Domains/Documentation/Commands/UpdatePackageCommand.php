<?php

namespace App\Domains\Documentation\Commands;

class UpdatePackageCommand
{
    public string $name;
    public string $slug;
    public string $description;
    public string $limited;
    public int $is_active;
    public int $price;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        $this->slug = $data['slug'];
        $this->description = $data['description'];
        $this->limited = $data['limited'];
        $this->is_active = $data['is_active'];
        $this->price = $data['price'];

    }
}
