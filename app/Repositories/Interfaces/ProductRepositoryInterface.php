<?php

namespace App\Repositories\Interfaces;

interface ProductRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveProducts();
    public function getProductsByCategory($category);
    public function getLowStockProducts($threshold = 10);
}