<?php

namespace App\Services;

use App\Dtos\ProductBrandDto;
use App\Models\ProductBrand;
use App\Repositories\Contracts\ProductBrandRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductBrandService
{
    public function __construct(protected ProductBrandRepositoryInterface $productBrandRepository) {}

    public function getAllProductBrands(Request $request): LengthAwarePaginator
    {
        $length = $request->input('length', 10);
        $search = $request->input('search');
        $status = $request->input('status');

        $sortColumnIndex = $request->input('order.0.column');
        $sortDirection = $request->input('order.0.dir', 'desc');

        $columns = [
            0 => 'id',
            1 => 'name',
            2 => 'slug',
            3 => 'code',
            4 => 'supplier_id',
            5 => 'sequence',
            6 => 'image',
            7 => 'release date',
            8 => 'release time',
            9 => 'is_active',
        ];

        $sortColumn = $columns[$sortColumnIndex] ?? 'id';

        $query = $this->productBrandRepository->get($request);

        $query
            ->when($search && is_string($search), function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    foreach ((new ProductBrand)->getFillable() as $column) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                });
            })
            ->when($status, function ($q) use ($status) {
                $q->where('is_active', $status);
            });

        $query->orderBy($sortColumn, $sortDirection);

        return $length === -1
            ? $query->paginate($query->get()->count())
            : $query->paginate($length);
    }

    public function getProductBrandById(int $id): ?ProductBrand
    {
        $productBrand = $this->productBrandRepository->find($id);
        if (! $productBrand) {
            throw new ModelNotFoundException;
        }

        return $productBrand;
    }

    // public function storeProductBrand(ProductBrandDto $dto, array $data): ProductBrand
    // {
    //  //handleFileUploa
    //  return $this->productBrandRepository->create((array) $dto);
    //  }

    public function storeProductBrand(array $data): ProductBrand
    {

        $data['image'] = saveImage(
            file: $data['image'],
            folder: 'productbrand',
            filename: \Illuminate\Support\Str::random(5).'-'.now()
        );

        return $this->productBrandRepository->create($data);
    }

    public function updateProductBrand(int $id, array $data): ProductBrand
    {
        $data['image'] = saveImage(
            file: $data['image'],
            folder: 'productbrand',
            filename: \Illuminate\Support\Str::random(5).'-'.now()
        );

        return $this->productBrandRepository->update($id, $data);
    }

    public function deleteProductBrand(int $id): bool
    {
        return $this->productBrandRepository->delete($id);
    }
}
