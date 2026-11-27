<?php

namespace App\Http\Controllers\CMS;

use DataTables;
use App\WebMenu;
use App\ProductOption;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductOptionController extends Controller
{
   
    public function index(Request $request)
    {

        return view('cms.pages.product.product');
    }


    public function Datatable()
    {
        // gets the selects colums only
        $product = ProductOption::select(['id', 'icon', 'name']);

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

        return view('cms.pages.product_option.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $productOption = new ProductOption();

        if ($request->icon) {
            $productOption->icon = $request->icon;
        }
        $productOption->type = $request->type;
        $productOption->menu_id = $request->menu_id;
        $productOption->name = $request->name;
        $productOption->text = $request->text;
        $productOption->save();

        return redirect()->route('product');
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
            'productOption' => ProductOption::findorFail($id),
            'webMenu' => WebMenu::where('parent_id', '!=', 0)->get(),
        ];
       
        return view('cms.pages.product_option.add', $data);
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
        $productOption =  ProductOption::findorFail($id);

        if ($request->icon) {
            $productOption->icon = $request->icon;
        }
        $productOption->type = $request->type;
        $productOption->menu_id = $request->menu_id;
        $productOption->name = $request->name;
        $productOption->text = $request->text;
        $productOption->save();

        return redirect()->route('product');
    }

    public function Status(Request $request)
    {
        $response['status'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $status = $request->input('status');

        $item = ProductOption::find($id);

        if ($item->update(['status' => $status])) {

            // form helpers.php
            // logAction($request);

            $response['status'] = true;
            $response['message'] = 'Product status updated successfully.';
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
         $productOption =  ProductOption::findorFail($request->id);

        // apply your conditional check here
        if (false) {
            $response['error'] = '';
            return response()->json($response, 409);
        } else {
            $response = $productOption->delete();
            // form helpers.php
            logAction($request);

            return response()->json($response, 200);
        }
    }
}
