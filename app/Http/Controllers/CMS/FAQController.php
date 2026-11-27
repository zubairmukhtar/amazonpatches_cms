<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\FAQ;
use App\FAQCategory;
use Illuminate\Http\Request;
use DataTables;
use DB;

class FAQController extends Controller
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

        $data['faqCategory'] = FAQCategory::where('status',1)->get();

        return view('cms.faq.faq', $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function datatable()
    {
        // gets the selects colums only
        $roles = FAQ::with(['category' => function($query){
            $query->select('id','name');
        }])->select(['sm_faq.id','sm_faq_category_id', 'heading', 'text', 'sm_faq.status']);

        return DataTables::of($roles)->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'faqCategory' => FAQCategory::where('status',1)->get(),
            'isEdit' => false,
        ];

        return view('cms.faq.add-faq', $data);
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
            'sm_faq_category_id' => "required|exists:web.sm_faq_categories,id",
            'heading'            => "required",
            'text'               => "required",
        ]);

        FAQ::create($request->except('_token'));

        // form helpers.php
        logAction($request);

        return redirect()->route('faq');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\FAQ  $faq
     * @return \Illuminate\Http\Response
     */
    public function edit(FAQ $faq)
    {
        $data = [
            'faq' => $faq,
            'faqCategory' => FAQCategory::where('status',1)->get(),
            'isEdit' => true,
        ];

        return view('cms.faq.add-faq', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\FAQ  $faq
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,FAQ $faq)
    {
        $request->validate([
            'sm_faq_category_id' => "required|exists:web.sm_faq_categories,id",
            'heading'            => "required",
            'text'               => "required",
        ]);

        $faq->name = $request->name;
        $faq->save();

        // form helpers.php
        logAction($request);

        return redirect()->route('faq');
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

        $item = FAQ::find($id);

        if ($item->update(['status' => $status])) {

            // form helpers.php
            logAction($request);

            $response['status'] = true;
            $response['message'] = 'User status updated successfully.';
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
        $user = FAQ::findOrFail($request->id);

        // apply your conditional check here
        if ( false ) {
            $response['error'] = 'This Category has faq\'s assigned to it.';
            return response()->json($response, 409);
        } else {
            $response = $user->delete();

            // form helpers.php
            logAction($request);

            return response()->json($response, 200);
        }
    }
}
