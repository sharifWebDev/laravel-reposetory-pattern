<?php

namespace App\Http\Controllers\Api\V1;

use App\Dtos\ProductBrandDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductBrandRequest;
use App\Http\Requests\UpdateProductBrandRequest;
use App\Http\Resources\ProductBrandResource;
use App\Models\ProductBrand;
use App\Services\ProductBrandService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductBrandController extends Controller
{
    public function __construct(
        protected ProductBrandService $productBrandService,

    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {

            $productBrands = $this->productBrandService->getAllProductBrands($request);

            return success('Records retrieved successfully', ProductBrandResource::collection($productBrands));

        } catch (Exception $e) {

            info('Error retrieved ProductBrand!', [$e]);

            return error('Product Brands retrieved failed!.');

        }
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(StoreProductBrandRequest $request) : JsonResponse
    // {
    //    try {
    //         $dto = new ModlNameDto($request->validated());
    //         $productBrand = $this->productBrandService->storeProductBrand($dto);

    //         return success('Records saved successfully', new ProductBrandResource($productBrand));

    //     } catch (Exception $e) {

    //         info('Product Brands data insert failed!', [$e]);
    //         return error('Product Brands insert failed!.');
    //     }
    // }

    public function store(StoreProductBrandRequest $request): JsonResponse
    {
        try {

            $productBrand = $this->productBrandService->storeProductBrand($request->validated());

            return success('Records saved successfully', new ProductBrandResource($productBrand));

        } catch (Exception $e) {

            info('Product Brands data insert failed!', [$e]);

            return error('Product Brands insert failed!.');
        }
    }

    /**
     * Display the specified resource.
     */
    // public function show(ProductBrand $product_brand) : JsonResponse
    // {
    //     try {

    //         return success('Records retrieved successfully', new ProductBrandResource($product_brand));

    //     } catch (\Exception $e) {
    //         info('Product Brands data showing failed!', [$e]);
    //         return error('Product Brands retrieved failed!.');
    //     }
    // }

    public function find(int $id): JsonResponse
    {
        try {

            $product_brand = $this->productBrandService->getProductBrandById($id);

            if (! $product_brand) {
                throw new ModelNotFoundException;
            }

            return success('Records retrieved successfully', new ProductBrandResource($product_brand));

        } catch (\Exception $e) {
            info('Product Brands data showing failed!', [$e]);

            return error('Product Brands retrieval failed!');
        }
    }

    //   /**
    //    * Update the specified resource in storage.
    //    */
    //   public function update(UpdateProductBrandRequest $request, ProductBrand $product_brand): JsonResponse
    //   {
    //       try {

    //         $productBrand = $this->productBrandService->updateProductBrand($product_brand->id, $request->validated());

    //         return success('Records updated successfully', new ProductBrandResource($productBrand));

    //       } catch (\Exception $e) {
    //           info('Product Brands update failed!', [$e]);
    //           return error('Product Brands update failed!.');
    //       }
    //   }

    public function update(UpdateProductBrandRequest $request, int $id): JsonResponse
    {
        try {

            $productBrand = $this->productBrandService->getProductBrandById($id);

            // $dto = new ProductBrandDto($request->validated());
            // $this->productBrandService->updateProductBrand($productBrand->id, $dto->toArray());

            $this->productBrandService->updateProductBrand($productBrand->id, $request->validated());

            return success('Records updated successfully', new ProductBrandResource($productBrand));

        } catch (\Exception $e) {
            info('Product Brands update failed!', [$e]);

            return error('Product Brands update failed!.');
        }
    }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(ProductBrand $product_brand): JsonResponse
    // {
    //     try {

    //         if (! $product_brand) {
    //             return response()->json(['message' => 'Product Brands not found!'], 404);
    //         }

    //         $productBrand = $this->productBrandService->deleteProductBrand($product_brand->id);
    //         return success('Records deleted successfully');

    //     } catch (\Exception $e) {
    //         info('Product Brands delete failed!', [$e]);
    //         return error('Product Brands delete failed!.');
    //     }
    // }

    public function destroy(int $id): JsonResponse
    {
        try {

            $productBrand = $this->productBrandService->getProductBrandById($id);

            if (! $productBrand) {
                return response()->json(['message' => 'Product Brands not found!'], 404);
            }

            $this->productBrandService->deleteProductBrand($productBrand->id);

            return success('Records deleted successfully');

        } catch (\Exception $e) {
            info('Product Brands delete failed!', [$e]);

            return error('Product Brands delete failed!.');
        }
    }
}
