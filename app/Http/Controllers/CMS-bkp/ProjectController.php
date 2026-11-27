<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Category;
use App\WebMenu;
use App\Color;
use App\Sizes;
use App\ProductDetail;
use App\ProductSize;
use App\ProductColor;
use App\ProductCategory;
use App\Product;
use phpDocumentor\Reflection\Types\Null_;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //getCurrentMenuId used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        $data['products'] = Product::with('webMenu', 'productDetails')->get();

        return view('cms.projects.index', $data);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'webMenus' => WebMenu::with('children')->where('status', 1)->get(),
            'colors' => Color::where('status', 1)->get(),
            'sizes' => Sizes::where('status', 1)->get(),
            'isEdit' => false,
        ];
        return view('cms.projects.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $product = new Product;
        $product->product_name = $request->name;
        $product->price = $request->price;
        $product->code = $request->code;
        $product->save();

        $productDetail = new ProductDetail;
        if ($request->image) {
            $productDetail->image = $request->image;
        }
        if ($request->gallery_image) {
            $productDetail->gallery_image = $request->gallery_image;
        }
        $productDetail->long_description = $request->description;
        $productDetail->product_id =   $product->id;
        $productDetail->save();

        foreach ($request->color_id   as $key => $value) {
            $productColor = new ProductColor;
            $productColor->product_id = $product->id;
            $productColor->color_id = $value;
            $productColor->save();
        }
        foreach ($request->size_id   as $key => $value) {
            $productSize = new ProductSize;
            $productSize->product_id = $product->id;
            $productSize->size_id = $value;
            $productSize->save();
        }

        foreach ($request->product_category_id   as $key => $value) {
            $productCategory = new ProductCategory;
            $productCategory->product_id            = $product->id;
            $productCategory->product_category_id   = $value;
            $productCategory->save();
        }

        // form helpers.php
        logAction($request);
        return redirect()->route('project');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Network  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $project)
    {
        $colorIds = ProductColor::where('product_id', $project->id)
            ->pluck('color_id')->toArray();
        $sizeIds =  ProductSize::where('product_id', $project->id)
            ->pluck('size_id')->toArray();
        $productCategorId = ProductCategory::where('product_id', $project->id)
            ->pluck('product_category_id')->toArray();

        $data = [
            'webMenus' => WebMenu::with('children')->where('status', 1)->get(),
            'colors' => Color::whereStatus(1)->get(),
            'sizes' => Sizes::where('status', 1)->get(),
            'categories' => Category::where('status', 1)->get(),
            'project' => $project->load('productDetails'),
            'colorIds'  =>  $colorIds,
            'sizeIds'  => $sizeIds,
            'productCategorIds' => $productCategorId,
            'isEdit' => true,
        ];

        return view('cms.projects.add', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Category  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $project)
    {
        $project->product_name = $request->name;
        $project->price = $request->price;
        $project->code = $request->code;
        $project->save();

        $productId = ProductDetail::where('product_id', $project->id)->first();
        if ($request->image) {
            $productId->image = $request->image;
        }
        if ($request->gallery_image) {
            $productId->gallery_image = $request->gallery_image;
        }
        $productId->long_description = $request->description ?? "Null";
        $productId->product_id =   $project->id;
        $productId->save();

        ProductColor::where('product_id', $project->id)->delete();
        foreach ($request->color_id   as $key => $value) {
            $productColor = new ProductColor;
            $productColor->product_id = $project->id;
            $productColor->color_id = $value;
            $productColor->save();
        }

        ProductSize::where('product_id', $project->id)->delete();
        foreach ($request->size_id   as $key => $value) {
            $productSize = new  ProductSize;
            $productSize->product_id = $project->id;
            $productSize->size_id = $value;
            $productSize->save();
        }

        ProductCategory::where('product_id', $project->id)->delete();
        foreach ($request->product_category_id   as $key => $value) {
            $productCategory                        = new ProductCategory;
            $productCategory->product_id            = $project->id;
            $productCategory->product_category_id   = $value;
            $productCategory->save();
        }
        // form helpers.php
        logAction($request);

        return redirect()->route('project');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function status(Request $request)
    {

        $response['status'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $status = $request->input('status');

        $item = Product::find($id);

        if ($item->update(['status' => $status])) {

            // form helpers.php
            logAction($request);

            $response['status'] = true;
            $response['message'] = 'Project status updated successfully.';
            return response()->json($response, 200);
        }

        return response()->json($response, 409);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        $product = Product::findOrFail($request->id);

        // apply your conditional check here
        if (false) {
            $response['error'] = 'This Product has something assigned to it.';
            return response()->json($response, 409);
        } else {
            $response = $product->delete();
            $response = ProductColor::where('product_id', $request->id)->delete();
            $response = ProductSize::where('product_id', $request->id)->delete();
            $response = ProductCategory::where('product_id', $request->id)->delete();
            $response = ProductDetail::where('product_id', $request->id)->delete();

            // form helpers.php
            logAction($request);

            return response()->json($response, 200);
        }
    }
}
