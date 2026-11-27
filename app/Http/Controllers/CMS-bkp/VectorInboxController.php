<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\VectorInbox;
use DataTables;
use Auth;
use App\User;
use App\UserWeb;
use App\VectorSendToClient;
use App\VectorOrderDetail;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use App\VectorSendtoClientDetail;

class VectorInboxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //getCurrentMenuId used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        return view('cms.vectors.inbox.index', $data);
    }

    public function datatable()
    {
        $roles = VectorInbox::where('to_user', Auth::id())->latest()->with(["from_user" => function ($query) {
            $query->select("id", "name", "status");
        }]);

        return DataTables::of($roles)->make(true);
    }


    public function download($id)
    {

        $vectorOrderDetail = VectorOrderDetail::where('vector_order_id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $vectorOrderDetail->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.cms_file_url');

            $vectorOrderDetail = VectorOrderDetail::where('vector_order_id', $id)->get();

            $files = [];
            foreach ($vectorOrderDetail as $i => $value) {

                $files[$value->id] =  $url . $value->file;
            }
            foreach ($files as $file) {
                $relativeNameInZipFile = basename($file);
                $zip->addFile($file, $relativeNameInZipFile);
            }

            $zip->close();
        }
        return response()->download($fileName);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sendToClientVector(Request $request)
    {
       
        $request->validate([
            'file' => 'required',
            'vector_name' => 'required',
            'width' => 'required',
            'height' => 'required',
            'color_type' => 'required',
            'order_type' => 'required',
            'order_fabric' => 'required',
            'instruction' => 'required',
        ]);

        $sendToClientVector = new VectorSendToClient;
        $sendToClientVector->order_id = $request->order_id;
        $sendToClientVector->vector_name = $request->vector_name;
        $sendToClientVector->width = $request->width;
        $sendToClientVector->height = $request->height;
        $sendToClientVector->color = $request->color_type;
        $sendToClientVector->order = $request->order_type;
        $sendToClientVector->order_fabric = $request->order_fabric;
        $sendToClientVector->instruction = $request->instruction;
        $sendToClientVector->status = $request->status;
        $sendToClientVector->order_status_revision = $request->order_status_revision;
        $sendToClientVector->save();


        if ($request->file) {
            foreach ($request["file"] as $value) {
                $vectorSendtoClientDetail = new VectorSendtoClientDetail();
                $vectorSendtoClientDetail->vector_send_to_client_id = $sendToClientVector->id;
                $vectorSendtoClientDetail->file =  $value;
                $vectorSendtoClientDetail->save();
            }
        }

        return redirect()->route('vector.inbox');
    }

    public function show(VectorInbox  $inbox)
    {
        $user = Auth::user();
        if ($user->user_type == 1) {
            $users = User::where('user_type', '=', 0)->get();
        } else {
            $users = User::where('user_type', '=', 1)->get();
        }
        $webUsers = UserWeb::where('status', 1)->get();

        $data = [
            'users' => $users,
            'webUsers' => $webUsers,
            'vectorInbox' =>  $inbox,
        ];

        return view('cms.vectors.inbox.vector_inbox_view', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destory(Request $request)
    {
        VectorInbox::where([['to_user', '=', Auth::user()->id], ['id', '=', $request->deleteId]])->first()->delete();
        return ["status" => true];
    }
}
