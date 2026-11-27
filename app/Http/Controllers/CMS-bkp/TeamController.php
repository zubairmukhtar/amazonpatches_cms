<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Team;

class TeamController extends Controller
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

        return view('cms.teams.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function Datatable()
    {
        // gets the selects colums only
        $team = Team::select(['id', 'icon', 'heading', 'is_featured', 'status']);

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

        return view('cms.teams.add', $data);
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
            'heading' => 'required',
            'second_heading' => 'required',
            'text' => 'required'
        ]);

        $team = new Team;
        if ($request->icon) {
            $team->icon = $request->icon;
        }

        $team->heading = $request->heading;
        $team->second_heading = $request->second_heading;
        $team->facebook = $request->facebook;
        $team->twitter = $request->twitter;
        $team->linkedinn = $request->linkedin;
        $team->instragram = $request->instagram;
        $team->text = $request->text;
        $team->save();

        return redirect()->route('team');
    }

    /**
     * Show the form for editing the resource
     *
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function edit(Team $team)
    {
        $data = [
            'isEdit' => true,
            'team' => $team,
        ];

        return view('cms.teams.add', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Team $team)
    {
        // dd($request->all());
        if ($request->icon) {
            $team->icon = $request->icon;
        }

        $team->heading = $request->heading;
        $team->second_heading = $request->second_heading;
        $team->facebook = $request->facebook;
        $team->twitter = $request->twitter;
        $team->linkedinn = $request->linkedin;
        $team->instragram = $request->instagram;
        $team->text = $request->text;
        $team->save();


        return redirect()->route('team');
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

        $item = Team::find($id);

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

        $item = Team::find($id);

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
        $cms = Team::findOrFail($request->id);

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
