<?php

namespace App\Http\Controllers\CMS;

use App\CMS;
use App\Product;
use App\WebMenu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DataTables;
class ProductTopSetionController extends Controller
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
        $cms = CMS::with('weMenu')->select(['id','menu_id', 'icon', 'heading', 'status'])->where('type',1);

        return DataTables::eloquent($cms)->make();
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

        return view('cms.pages.product_top_section.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        

        $cms = new CMS();

        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->type    = 1;
        $cms->menu_id = $request->menu_id;
        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->save();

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
            'cms' => CMS::findorFail($id),
            'webMenu' => WebMenu::where('parent_id', '!=', 0)->get(),
        ];

        return view('cms.pages.product_top_section.add', $data);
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
        $cms =  CMS::findorFail($id);

        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->menu_id = $request->menu_id;
        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->save();

        return redirect()->route('product');
    }

    public function Status(Request $request)
    {
        $response['status'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $status = $request->input('status');

        $item = CMS::find($id);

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
        
        $product =  CMS::findorFail($request->id);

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
