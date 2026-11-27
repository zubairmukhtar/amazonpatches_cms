<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\PatchesInbox;
use DataTables;
use Auth;
use App\User;
use Illuminate\Support\Facades\Storage;
use App\PatchesInboxDetails;
use ZipArchive;

class PatchesInboxController extends Controller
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
        return view('cms.patches.inbox.index', $data);
    }

    public function datatable()
    {
        $roles = PatchesInbox::where('to_user', Auth::id())->latest()->with(["from_user" => function ($query) {
            $query->select("id", "name", "status");
        }]);

        return DataTables::of($roles)->make(true);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Auth::user()->type == 1) {
            $users = User::where('type', '=', 0)->get();
        } else {
            $users = User::where('type', '=', 1)->get();
        }
        $data = [
            'users' =>  $users,
        ];
        return view('cms.patches.inbox.add', $data);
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
            'file_upload' => 'required',
            'patches_name' => 'required',
            'width' => 'required',
            'compose_images' => 'nullable',
            'height' => 'required',
            'embroidered' => 'required',
            'quantity' => 'required',
            'iron' => 'required',
            'instruction' => 'required',
        ]);
        $patchesInbox = new PatchesInbox();
        $patchesInbox->order_id    = $request->order_id;
        $patchesInbox->patches_name = $request->patches_name;
        $patchesInbox->width = $request->width;
        $patchesInbox->height = $request->height;
        $patchesInbox->embroidered = $request->embroidered;
        $patchesInbox->quantity = $request->quantity;
        $patchesInbox->iron = $request->iron;
        $patchesInbox->instruction = $request->instruction;
        $patchesInbox->to_user = $request->users;
        $patchesInbox->from_user = Auth::user()->id;
        $patchesInbox->status = $request->status ?? 0;

        $patchesInbox->save();

        foreach ($request["file_upload"] as $value) {
            $vectorSendtoClientDetail = new PatchesInboxDetails();
            $vectorSendtoClientDetail->patches_inbox_id  = $patchesInbox->id;
            $vectorSendtoClientDetail->file = $value;
            if ($request->compose_images == 1) {
                $vectorSendtoClientDetail->compose_images   = 1;
                $vectorSendtoClientDetail->file = $value;
            }
            $vectorSendtoClientDetail->save();
        }
        return redirect()->route('patches.inbox');
    }

    public function show(PatchesInbox  $inbox)
    {
        $user = Auth::user();
        if ($user->user_type == 1) {
            $users = User::where('user_type', '=', 0)->get();
        } else {
            $users = User::where('user_type', '=', 1)->get();
        }
        $data = [
            'users' => $users,
            'patchesInbox' =>  $inbox,
        ];
        return view('cms.patches.inbox.patches_inbox_view', $data);
    }

    public function download($id)
    {          return $id;
         $patchesInboxDetails = PatchesInboxDetails::where('patches_inbox_id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $patchesInboxDetails->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.cms_file_url');

            $patchesInboxDetails = PatchesInboxDetails::where('patches_inbox_id', $id)->get();


            $files = [];
            foreach ($patchesInboxDetails as $i => $value) {
               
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destory(Request $request)
    {
        PatchesInbox::where([['to_user', '=', Auth::user()->id], ['id', '=', $request->deleteId]])->first()->delete();
        return ["status" => true];
    }
}
