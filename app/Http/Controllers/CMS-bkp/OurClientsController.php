<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\OurClient;
use DataTables;

class OurClientsController extends Controller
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

        return view('cms.our_clients.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Datatable()
    {
        // gets the selects colums only
        $team = OurClient::select(['id', 'icon', 'is_featured', 'status']);

        return DataTables::eloquent($team)->make();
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
        ];

        return view('cms.our_clients.add', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'icon' => 'required',
        ]);

        $ourClient = new OurClient;
        $ourClient->icon = $request->icon;
        $ourClient->name = $request->name;
        $ourClient->save();

        return redirect()->route('client');
    }

    /**
     * Show the form for editing the resource
     *
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function edit(OurClient $ourClient)
    {
        $data = [
            'isEdit' => true,
            'ourClient' => $ourClient,
        ];

        return view('cms.our_clients.add', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OurClient $ourClient)
    {

        $ourClient->icon = $request->icon;
        $ourClient->name = $request->name;
        $ourClient->save();

        return redirect()->route('client');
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

        $item = OurClient::find($id);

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
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function feature(Request $request)
    {
        $response['is_featured'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $is_featured = $request->input('featured');

        $item = OurClient::find($id);

        if ($item->update(['is_featured' => $is_featured])) {


            $response['is_featured'] = true;
            $response['message'] = 'CMS feature updated successfully.';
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
        $cms = OurClient::findOrFail($request->id);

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
