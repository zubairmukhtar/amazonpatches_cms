<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CMS;
use DataTables;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {


        return view('cms.pages.about.about');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Datatable()
    {
        // gets the selects colums only
        $cms = CMS::select(['id', 'icon', 'heading', 'status'])->where('type', 6);

        return DataTables::eloquent($cms)->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Create()
    {
        $data = [
            'isEdit' => false,
        ];

        return view('cms.pages.about.add', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function Store(Request $request)
    {

        $cms = new CMS;

        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->type = 6;
        $cms->save();

        return redirect()->route('about');
    }

    /**
     * Show the form for editing the resource
     *
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function Edit(CMS $cms)
    {
        $data = [
            'isEdit' => true,
            'about' => $cms,
        ];

        return view('cms.pages.about.add', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function Update(Request $request, CMS $cms)
    {
        // dd($request->all());

        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->type = 6;
        $cms->save();

        return redirect()->route('about');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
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
            $response['message'] = 'CMS status updated successfully.';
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
    public function Destroy(Request $request)
    {
        $cms = CMS::findOrFail($request->id);

        // apply your conditional check here
        if (false) {
            $response['error'] = '';
            return response()->json($response, 409);
        } else {
            $response = $cms->delete();
            // form helpers.php
            // logAction($request);

            return response()->json($response, 200);
        }
    }
}
