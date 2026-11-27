<?php

namespace App\Http\Controllers\CMS;

use DataTables;
use App\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\WebMenu;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        return view('cms.pages.product.product');
    }

    public function Datatable()
    {
        // gets the selects colums only
        $product = Product::select(['id', 'icon', 'name','is_featured', 'status']);

        return DataTables::eloquent($product)->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'isEdit' => false,
            'webMenu' => WebMenu::where('parent_id', '!=', 0)->get(),
        ];

        return view('cms.pages.product.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $product = new Product();

        if ($request->icon) {
            $product->icon = $request->icon;
        }
        $product->menu_id = $request->menu_id;
        $product->name = $request->heading;
        $product->text = $request->text;
        $product->save();

        return redirect()->route('product');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = [
            'isEdit' => true,
            'product' => Product::findorFail($id),
            'webMenu' => WebMenu::where('parent_id', '!=', 0)->get(),
        ];

        return view('cms.pages.product.add', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $product =  Product::findorFail($id);

        if ($request->icon) {
            $product->icon = $request->icon;
        }
        $product->menu_id = $request->menu_id;
        $product->name = $request->heading;
        $product->text = $request->text;
        $product->save();

        return redirect()->route('product');
    }

    public function Status(Request $request)
    {
        $response['status'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $status = $request->input('status');

        $item = Product::find($id);

        if ($item->update(['status' => $status])) {

            // form helpers.php
            // logAction($request);

            $response['status'] = true;
            $response['message'] = 'Product status updated successfully.';
            return response()->json($response, 200);
        }

        return response()->json($response, 409);
    }

    public function featured(Request $request)
    {
        $response['is_featured'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $is_featured = $request->input('is_featured');

        $item = Product::find($id);

        if ($item->update(['is_featured' => $is_featured])) {

            // form helpers.php
            // logAction($request);

            $response['status'] = true;
            $response['message'] = 'Product featured updated successfully.';
            return response()->json($response, 200);
        }

        return response()->json($response, 409);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function Destroy(Request $request)
    {
        $product =  Product::findorFail($request->id);

        // apply your conditional check here
        if (false) {
            $response['error'] = '';
            return response()->json($response, 409);
        } else {
            $response = $product->delete();
            // form helpers.php
            logAction($request);

            return response()->json($response, 200);
        }
    }
}
