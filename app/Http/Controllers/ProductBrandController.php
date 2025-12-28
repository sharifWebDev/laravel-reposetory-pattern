<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View|RedirectResponse
    {
        try {

            return view('admin.product_brands.index');

        } catch (Exception $e) {

            info('Error showing Product Brands!', [$e]);

            return redirect()->back()->with('error', 'Product Brands showing failed!.');

        }
    }

    /**
     * Show the specified resource.
     *
     * @param  Product Brands $singularTableName
     * @return \Illuminate\View\View
     */
    public function create(): View|RedirectResponse
    {
        try {

            return view('admin.product_brands.create');

        } catch (Exception $e) {

            info('Error showing Product Brands!', [$e]);

            return redirect()->back()->with('error', 'Product Brands showing failed!.');

        }
    }

    /**
     * Edit the specified resource.
     *
     * @param  Request  $request
     * @param  Product Brands $singularTableName
     * @return \Illuminate\View\View
     */
    public function edit(): View|RedirectResponse
    {
        try {

            return view('admin.product_brands.edit');

        } catch (Exception $e) {

            info('Error showing Product Brands!', [$e]);

            return redirect()->back()->with('error', 'Product Brands showing failed!.');

        }
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\View\View
     */
    public function show(): View|RedirectResponse
    {
        try {

            return view('admin.product_brands.view');

        } catch (\Exception $e) {

            info('Product Brands data showing failed!', [$e]);

            return redirect()->back()->with('error', 'Product Brands showing failed!.');
        }
    }
}
