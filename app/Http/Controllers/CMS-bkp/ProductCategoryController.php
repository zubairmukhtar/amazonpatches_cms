<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\WebMenu;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //getCurrentMenuIdByRouteName used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        $data['webMenus'] = WebMenu::with('children')->get();

        return view('cms.product_category.index', $data);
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
            'webMenus' => WebMenu::where('parent_id', 0)->get(),
        ];

        return view('cms.product_category.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([

            'category_id'  => "required",
            'name'         => "required"
        ]);

        $webMenu = new  WebMenu();
        $webMenu->parent_id = $request->category_id;
        $webMenu->name     = $request->name;
        $webMenu->save();

        return redirect()->route('category');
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
    public function edit(WebMenu $webMenu)
    {
        $data = [
            'isEdit' => true,
            'webMenu' => $webMenu,
            'webMenus' => WebMenu::where('parent_id', 0)->get(),
            
        ];
        return view('cms.product_category.add', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, WebMenu $webMenu)
    {
        $webMenu->parent_id = $request->category_id;
        $webMenu->name     = $request->name;
        $webMenu->save();
        
        return redirect()->route('category');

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

        $item = WebMenu::find($id);

        if ($item->update(['status' => $status])) {

            // form helpers.php
            logAction($request);

            $response['status'] = true;
            $response['message'] = 'Web Menu status updated successfully.';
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
    public function destroy(Request $request)
    {
        $webMenu = WebMenu::findOrFail($request->id);
        WebMenu::where('parent_id',  $webMenu->id)->delete();

        if (false) {
            $response['error'] = 'This category has Cases assgined to it';
            return response()->json($response, 409);
        } else {
            $response = $webMenu->delete();
            // form helpers.php
            logAction($request);

            return response()->json($response, 200);
        }
    }
}
