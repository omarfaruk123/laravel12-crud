<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function getActiveProducts()
    {
        return $this->model->where('status', 'active')->get();
    }

    public function getProductsByCategory($category)
    {
        return $this->model->where('category', $category)->get();
    }

    public function getLowStockProducts($threshold = 10)
    {
        return $this->model->where('stock', '<', $threshold)->get();
    }
}