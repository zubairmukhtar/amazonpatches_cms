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
use App\Mail\PatchOrderMail;
use App\Patches;
use Mail;
use Log;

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
        // Log incoming data for debugging
        // dd($request->all()); (commented out since dd halts execution)

        // Check if a record with the given order_id exists
        $patchesInbox = PatchesInbox::where('order_id', $request->order_id)->first();

        if ($patchesInbox) {
            // Update status if record exists
            $patchesInbox->status = $request->status;
            $patchesInbox->save();
        }

        // Create a new record in PatchesInbox
        $newPatchesInbox = new PatchesInbox();
        $newPatchesInbox['order_id'] = $request->order_id;
        $newPatchesInbox['patches_name'] = $request->patches_name;
        $newPatchesInbox['width'] = $request->width;
        $newPatchesInbox['height'] = $request->height;
        $newPatchesInbox['embroidered'] = $request->embroidered;
        $newPatchesInbox['quantity'] = $request->quantity;
        $newPatchesInbox['instruction'] = $request->instruction;
        $newPatchesInbox['to_user'] = $request->users;
        $newPatchesInbox['from_user'] = Auth::user()->id;
        $newPatchesInbox['status'] = $request->status ?? 0;

        $newPatchesInbox->save();

        // Handle file uploads
        if ($request->has('file_upload')) {
            foreach ($request->file_upload as $value) {
                $patchesInboxDetails = new PatchesInboxDetails();
                $patchesInboxDetails->patches_inbox_id = $newPatchesInbox->id;
                $patchesInboxDetails->file = $value;

                if ($request->compose_images == 1) {
                    $patchesInboxDetails->compose_images = 1;
                }

                $patchesInboxDetails->save();
            }
        }

        // Fetch email and optionally send an email notification
        $newPatchesInbox['email'] = User::where('id', $request->users)->value('email');
        // Mail::to($newPatchesInbox['email'])->send(new PatchOrderMail($newPatchesInbox));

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
    {
        // Fetch the first patch detail by patches_inbox_id
        $patchDetail = PatchesInboxDetails::where('patches_inbox_id', $id)->first();

        if (!$patchDetail) {
            return response()->json(['error' => 'No patches found for this ID'], 404);
        }

        // Define folder and zip file name
        $fileName = 'AP_' . $id . '.zip';
        $zipFilePath = storage_path("app/$fileName");

        // Create a new ZipArchive instance
        $zip = new \ZipArchive;

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            // Get the base URL from environment configuration
            $url = env('MEDIA_FETCH_URL');
            $filePath = $url . '/' . $patchDetail->file;
            $relativeNameInZipFile = basename($filePath);

            // Check if the file exists before adding it to the zip
            $fileContents = @file_get_contents($filePath);
            if ($fileContents !== false) {
                $tempPath = sys_get_temp_dir() . '/' . $relativeNameInZipFile;
                file_put_contents($tempPath, $fileContents);
                $zip->addFile($tempPath, $relativeNameInZipFile);
            } else {
                // Log missing files
                \Log::warning("File does not exist or cannot be fetched: $filePath");
            }

            // Close the zip archive
            $zip->close();
        } else {
            return response()->json(['error' => 'Failed to create zip file'], 500);
        }

        // Return the zip file as a download response and clean up temp files
        return response()->download($zipFilePath)->deleteFileAfterSend(true);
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
