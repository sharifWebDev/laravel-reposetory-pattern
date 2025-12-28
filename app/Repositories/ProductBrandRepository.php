<?php

namespace App\Repositories;

use App\Models\ProductBrand;
use App\Repositories\Contracts\ProductBrandRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProductBrandRepository extends BaseRepository implements ProductBrandRepositoryInterface
{
    public function __construct(ProductBrand $product_brand)
    {
        parent::__construct($product_brand);
    }

    public function findByEmail(string $email): ?Model
    {
        return $this->model->where('email', $email)->first();
    }

    public function export(Request $request): Builder
    {
        return $this->model->newQuery();
    }
}
