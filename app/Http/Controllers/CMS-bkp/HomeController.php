<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use App\CMS;
use Illuminate\Http\Request;
use DataTables;
use File;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $cms = CMS::get();

        $data['home'] = $cms->where('type', 3)->first();

        return view('cms.pages.home.home', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function homeUpdate(Request $request)
    {
        $cms = CMS::where('type', 3)->first();

        $cms->icon = $request->icon;
        $cms->text = $request->text;
        $cms->save();

        return redirect()->route('home');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function servicesDatatable()
    {
        // gets the selects colums only
        $cms = CMS::select(['id', 'icon', 'heading', 'status'])->where('type', 2);

        return DataTables::eloquent($cms)->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function servicesCreate()
    {
        $data = [
            'isEdit' => false,
        ];

        return view('cms.pages.home.add', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function servicesStore(Request $request)
    {


        $cms = new CMS;

        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->type = 2;
        $cms->save();


        return redirect()->route('home');
    }

    /**
     * Show the form for editing the resource
     *
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function servicesEdit(CMS $cms)
    {
        $data = [
            'isEdit' => true,
            'services' => $cms,
        ];

        return view('cms.pages.home.add', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function servicesUpdate(Request $request, CMS $cms)
    {
        // dd($request->all());

        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->type = 2;
        $cms->save();

        return redirect()->route('home');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function servicesStatus(Request $request)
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
    public function servicesDestroy(Request $request)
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


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function teamDatatable()
    {
        // gets the selects colums only
        $cms = CMS::select(['id', 'icon', 'heading', 'status'])->where('type', 4);

        return DataTables::eloquent($cms)->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function teamCreate()
    {
        $data = [
            'isEdit' => false,
        ];

        return view('cms.pages.home.add-team', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function teamStore(Request $request)
    {

        $cms = new CMS;

        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->heading = $request->heading;
        $cms->second_heading = $request->second_heading;
        $cms->facebook = $request->facebook;
        $cms->twitter = $request->twitter;
        $cms->linkedinn = $request->linkedin;
        $cms->instragram = $request->instagram;
        $cms->text = $request->text;
        $cms->type = 4;
        $cms->save();


        return redirect()->route('home');
    }

    /**
     * Show the form for editing the resource
     *
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function teamEdit(CMS $cms)
    {
        $data = [
            'isEdit' => true,
            'team' => $cms,
        ];

        return view('cms.pages.home.add-team', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function teamUpdate(Request $request, CMS $cms)
    {
        // dd($request->all());

        if ($request->icon) {
            $cms->icon = $request->icon;
        }


        if ($request->icon) {
            $cms->icon = $request->icon;
        }

        $cms->heading = $request->heading;
        $cms->second_heading = $request->second_heading;
        $cms->facebook = $request->facebook;
        $cms->twitter = $request->twitter;
        $cms->linkedinn = $request->linkedin;
        $cms->instragram = $request->instagram;
        $cms->text = $request->text;
        $cms->type = 4;
        $cms->save();

        return redirect()->route('home');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function teamStatus(Request $request)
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
    public function teamDestroy(Request $request)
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


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function clientDatatable()
    {
        // gets the selects colums only
        $cms = CMS::select(['id', 'icon', 'status'])->where('type', 5);

        return DataTables::eloquent($cms)->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function clientCreate()
    {
        $data = [
            'isEdit' => false,
        ];

        return view('cms.pages.home.add-client', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function clientStore(Request $request)
    {
        $cms = new CMS;
        $cms->icon = $request->icon;
        $cms->type = 5;
        $cms->save();

        return redirect()->route('home');
    }

    /**
     * Show the form for editing the resource
     *
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function clientEdit(CMS $cms)
    {
        $data = [
            'isEdit' => true,
            'client' => $cms,
        ];

        return view('cms.pages.home.add-client', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\CMS $cms
     * @return \Illuminate\Http\Response
     */
    public function clientUpdate(Request $request, CMS $cms)
    {
        $cms->icon = $request->icon;
        $cms->type = 5;
        $cms->save();
        return redirect()->route('home');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function clientStatus(Request $request)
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
    public function clientDestroy(Request $request)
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
