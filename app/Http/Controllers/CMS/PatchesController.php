<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Patches;
use App\Mail\OrderShipped;
use App\User;
use App\UserWeb;
use DataTables;
use App\PatchesInbox;
use App\PatchesInboxDetails;
use App\PatchSendToClient;
use App\PatchSendToClientDetail;
use Auth;
use ZipArchive;
use App\Mail\PatchOrderMail;
use Mail;
use App\PatchesOrderRevision;
use App\PactchesSendToClient;
use App\Mail\PatchesClientToSendOrderMail;
use Illuminate\Support\Facades\Storage;

class PatchesController extends Controller
{
    public function index(Request $request)
    {
        //getCurrentMenuId used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        return view('cms.patches.patches', $data);
    }

    public function datatable()
    {
        $roles = Patches::with('users')->OrderBy('created_at', 'DESC')->Select(['id', 'embroidered', 'name', 'order_price', 'user_id', 'status', 'payment_status']);

        return DataTables::of($roles)->make(true);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Patches $patches)
    {

        $user = Auth::user();
        if ($user->user_type == 1) {
            $users = User::where('user_type', '=', 0)->get();
        } else {
            $users = User::where('user_type', '=', 1)->get();
        }
        $data = [
            'users' => $users,
            'patches' =>  $patches->load('patchesOrderRevision'),
        ];

        return view('cms.patches.patches _order_view', $data);
    }


    // public function dowload($id)
    // {
    //      dd($id);
    //     $digitizingOrder = Patches::where('id', $id)->first();

    //     $zip = new \ZipArchive;
    //     $folderName = $digitizingOrder->id;
    //     $fileName    =   $folderName . '.zip';

    //     if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

    //         $url = config('yourstitchart.web_download_url');

    //         $inboxFiles = json_decode(Patches::where('id', $id)->first()->image);

    //         $files = [];
    //         foreach ($inboxFiles as $i => $value) {
    //             $files[] =  $url . $value;
    //         }
    //     }

    //     foreach ($files as $file) {
    //         $relativeNameInZipFile = basename($file);
    //         $zip->addFile($file, $relativeNameInZipFile);
    //     }

    //     $zip->close();

    //     return response()->download($fileName);
    // }

    // public function dowloadOrderPatches($id)
    // {

    //     $digitizingOrder = PatchesOrderRevision::where('id', $id)->first();

    //     $zip = new \ZipArchive;
    //     $folderName = $digitizingOrder->id;
    //     $fileName    =   $folderName . '.zip';

    //     if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

    //         $url = config('yourstitchart.web_download_url');

    //         $inboxFiles = json_decode(PatchesOrderRevision::where('id', $id)->first()->image);

    //         $files = [];
    //         foreach ($inboxFiles as $i => $value) {
    //             $files[] =  $url . $value;
    //         }
    //     }

    //     foreach ($files as $file) {
    //         $relativeNameInZipFile = basename($file);
    //         $zip->addFile($file, $relativeNameInZipFile);
    //     }

    //     $zip->close();

    //     return response()->download($fileName);
    // }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sendToClientPatchesFiles(Request $request)
    {

        $patchesOrder = Patches::findorFail($request->order_id);

        if ($request->status == 1) {
            $patchesOrder->status = "in_progress";
        } elseif ($request->status == 2) {
            $patchesOrder->status = "completed";
        } elseif ($request->status == 3) {
            $patchesOrder->status = "cenceled";
        } elseif ($request->status == 4) {
            $patchesOrder->status = "pending";
        }
        $patchesOrder->save();

        $patchSendToClient = new PactchesSendToClient();
        $patchSendToClient->order_id    = $request->order_id;
        $patchSendToClient->patches_name = $request->patches_name;
        $patchSendToClient->width = $request->width;
        $patchSendToClient->height = $request->height;
        $patchSendToClient->embroidered = $request->embroidered;
        $patchSendToClient->quantity = $request->quantity;
        $patchSendToClient->instruction = $request->instruction;
        $patchSendToClient->status = $request->status;
        $patchSendToClient->save();


        foreach ($request["file_upload"] as $value) {
            $vectorSendtoClientDetail = new PatchSendToClientDetail();
            $vectorSendtoClientDetail->patches_send_to_client_id     = $patchSendToClient->id;
            $vectorSendtoClientDetail->file = $value;
            $vectorSendtoClientDetail->save();
        }

        $user_Id = Patches::where('id', $request->order_id)->first()->user_id;
        $patchSendToClient['email'] = UserWeb::where('id', $user_Id)->first()->email;
        // Mail::to($patchSendToClient['email'])->send(new PatchesClientToSendOrderMail($patchSendToClient));

        return redirect()->route('patches');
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
        $patchesInbox['order_id']    = $request->order_id;
        $patchesInbox['patches_name'] = $request->patches_name;
        $patchesInbox['width'] = $request->width;
        $patchesInbox['height'] = $request->height;
        $patchesInbox['embroidered'] = $request->embroidered;
        $patchesInbox['quantity'] = $request->quantity;
        $patchesInbox['iron'] = $request->iron;
        $patchesInbox['instruction'] = $request->instruction;
        $patchesInbox['to_user'] = $request->users;
        $patchesInbox['from_user'] = Auth::user()->id;
        $patchesInbox['status'] = $request->status ?? 0;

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


        $patchesInbox['email'] = User::where('id', $request->users)->first()->email;
        Mail::to($patchesInbox['email'])->send(new PatchOrderMail($patchesInbox));



        return redirect()->route('patches');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Patches $patches, Request $request)
    {
        $data = [

            'patches' => $patches

        ];

        return view('cms.patches.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Patches $patches)
    {
        if ($request->status) {
            $patches->status = $request->status;
            $patches->save();
        } else {
            $patches->name = $request->patches_name;
            $patches->width = $request->width;
            $patches->height = $request->height;
            $patches->embroidered = $request->embroidered;
            $patches->iron = $request->iron;
            $patches->instruction      = $request->instruction;
            $patches->save();
        }

        return redirect()->route('patches');
    }

    public function download($id)
    {
        // Fetch the patches order by ID
        $patchesOrder = Patches::find($id);

        if (!$patchesOrder) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Define folder and zip file name
        $folderName = $patchesOrder->id;
        $fileName = 'AP_' . $folderName . '.zip';
        $zipFilePath = storage_path("app/$fileName");

        // Create a new ZipArchive instance
        $zip = new \ZipArchive;

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            // Get the base URL from configuration
            $url = env('FILE_DOWNLOAD_URL');

            // Decode image JSON data into an array
            $imageFiles = json_decode($patchesOrder->image, true);

            if (!$imageFiles || !is_array($imageFiles)) {
                return response()->json(['error' => 'No images found for this order'], 404);
            }

            // Loop through each image URL and add it to the zip
            foreach ($imageFiles as $image) {
                $filePath = $url . '/' . $image;
                $relativeNameInZipFile = basename($filePath);

                // Check if the file exists locally before adding it to the zip
                $fileContents = @file_get_contents($filePath);
                if ($fileContents !== false) {
                    $tempPath = sys_get_temp_dir() . '/' . $relativeNameInZipFile;
                    file_put_contents($tempPath, $fileContents);
                    $zip->addFile($tempPath, $relativeNameInZipFile);
                } else {
                    // Log missing files
                    \Log::warning("File does not exist or cannot be fetched: $filePath");
                }
            }

            // Close the zip archive
            $zip->close();
        } else {
            return response()->json(['error' => 'Failed to create zip file'], 500);
        }

        // Return the zip file as a download response
        return response()->download($zipFilePath)->deleteFileAfterSend(true);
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

        $item = Patches::find($id);

        if ($item->update(['status' => $status])) {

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


        $patches = Patches::findOrFail($request->deleteId);

        // apply your conditional check here
        if (false) {
            $response['error'] = 'This Patches has something assigned to it.';
            return response()->json($response, 409);
        } else {
            $response = $patches->delete();


            return response()->json($response, 200);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyall(Request $request)
    {
        $multiId = $request->ids;

        $patchesOrder = Patches::whereIn('id', $multiId);

        $response = $patchesOrder->delete();

        return response()->json($response, 200);
    }

    public function patchesPrice(Request $request)
    {

        $patchesOrderId = Patches::where('id', $request->order_id)->first();

        $input['order_price']  = $request->order_price;

        $patchesOrderId->update($input);

        return redirect()->route('patches');
    }
}
