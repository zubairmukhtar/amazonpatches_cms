<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\FreeDownload;
use DataTables;
use App\FreeDownloadFiles;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FreeDownloadController extends Controller
{
    public function index(Request $request)
    {
        //getCurrentMenuId used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        return view('cms.free_download.index', $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function datatable()
    {
        $roles = FreeDownload::Select(['id', 'icon', 'name'])->latest();

        return DataTables::of($roles)->make(true);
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

        return view('cms.free_download.add-freedownload', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

         


        $freedownload = new FreeDownload();
        if ($request->icon) {
            $freedownload->icon = $request->icon;
        }

        $freedownload->name   = $request->name;
        $freedownload->width   = $request->width;
        $freedownload->height   = $request->height;
        $freedownload->stiches   = $request->stiches;
        $freedownload->save();

        if ($request->file_upload) {
            foreach ($request->file_upload as   $key => $value) {
                $freedownloadfiles = new FreeDownloadFiles();
                $freedownloadfiles->files =  $value;
                $freedownloadfiles->free_download_id = $freedownload->id;
                $freedownloadfiles->save();
            }
        }
        return redirect()->route('freedownload');
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(FreeDownload $freedownload)
    {
        $data = [
            'isEdit' => true,
            'freedownloads' => $freedownload->load('freeDownloadFiles')
        ];

        return view('cms.free_download.add-freedownload', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FreeDownload  $freedownload)
    {

        if ($request->icon) {
            $freedownload->icon = $request->icon;
        }

        $freedownload->name   = $request->name;
        $freedownload->width   = $request->width;
        $freedownload->height   = $request->height;
        $freedownload->stiches   = $request->stiches;
        $freedownload->save();

        FreeDownloadFiles::where('free_download_id', $freedownload->id)->delete();

        if ($request->file_upload) {
            foreach ($request->file_upload as   $key => $value) {

                $freedownloadfiles = new FreeDownloadFiles();
                $freedownloadfiles->files =  $value;
                $freedownloadfiles->free_download_id = $freedownload->id;
                $freedownloadfiles->save();
            }
        }
        return redirect()->route('freedownload');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        $freedownload = FreeDownload::findOrFail($request->deleteId);

        // $freedownloadfiles = FreeDownloadFiles::where('free_download_id', $request->deleteId)->delete();

        // apply your conditional check here
        if (false) {
            $response['error'] = 'This FreeDownload has something assigned to it.';
            return response()->json($response, 409);
        } else {
            Storage::disk('cms')->delete($freedownload->icon);
            $response = $freedownload->delete();
            return response()->json($response, 200);
        }
    }
}
