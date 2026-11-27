<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Patches;
use App\Mail\OrderShipped;
use App\User;
use Illuminate\Support\Facades\Mail;
use DataTables;
use App\PatchesInbox;
use App\PatchesInboxDetails;
use App\PatchSendToClient;
use App\PatchSendToClientDetail;
use Auth;
use ZipArchive;
use App\PatchesOrderRevision;
use App\PactchesSendToClient;
use Illuminate\Support\Facades\Storage;

class PatchesController extends Controller
{
    public function index(Request $request)
    {
        //getCurrentMenuId used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        return view('cms.patches.patches',$data);
    }

    public function datatable()
    {
        $roles = Patches::with('users')->OrderBy('created_at', 'DESC')->Select(['id','name' ,'order_price', 'user_id', 'status']);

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


    public function dowload($id)
    {

        $digitizingOrder = Patches::where('id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $digitizingOrder->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = json_decode(Patches::where('id', $id)->first()->image);

            $files = [];
            foreach ($inboxFiles as $i => $value) {
                $files[] =  $url . $value;
            }
        }
          
        foreach ($files as $file) {
            $relativeNameInZipFile = basename($file);
            $zip->addFile($file, $relativeNameInZipFile);
        }
       
        $zip->close();

        return response()->download($fileName);
    }

    public function dowloadOrderPatches($id)
    {

        $digitizingOrder = PatchesOrderRevision::where('id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $digitizingOrder->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = json_decode(PatchesOrderRevision::where('id', $id)->first()->image);

            $files = [];
            foreach ($inboxFiles as $i => $value) {
                $files[] =  $url . $value;
            }
        }
          
        foreach ($files as $file) {
            $relativeNameInZipFile = basename($file);
            $zip->addFile($file, $relativeNameInZipFile);
        }
       
        $zip->close();

        return response()->download($fileName);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sendToClientPatchesFiles(Request $request)
    {
              
        $patchSendToClient = new PactchesSendToClient();
        $patchSendToClient->order_id    = $request->order_id;
        $patchSendToClient->patches_name = $request->patches_name;
        $patchSendToClient->width = $request->width;
        $patchSendToClient->height = $request->height;
        $patchSendToClient->embroidered = $request->embroidered;
        $patchSendToClient->quantity = $request->quantity;
        $patchSendToClient->iron = $request->iron;
        $patchSendToClient->instruction = $request->instruction;
        $patchSendToClient->status = $request->status;
        $patchSendToClient->patches_revision_status = $request->patches_revision_status;

        $patchSendToClient->save();

        foreach ($request["file_upload"] as $value) {
            $vectorSendtoClientDetail = new PatchSendToClientDetail();
            $vectorSendtoClientDetail->patches_send_to_client_id     = $patchSendToClient->id;
            $vectorSendtoClientDetail->file = $value;
            $vectorSendtoClientDetail->save();
        }

        return redirect()->route('patches');
    }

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
  
        $vectorOrders = Patches::where('id', $id)->first();
  
        $zip = new \ZipArchive;
        $folderName = $vectorOrders->id;
        $fileName    =   $folderName . '.zip';
  
        if ($zip->open(($fileName), \ZipArchive::CREATE) === TRUE) {
  
            $url = config('yourstitchart.web_download_url');
  
            $vectorOrders = json_decode(Patches::where('id', $id)->first()->image);
  
            $files = [];
            foreach ($vectorOrders as $i => $value) {
                $files[] =  $url . $value;
            }
        }
          
        foreach ($files as $file) {
            $relativeNameInZipFile = basename($file);
            $zip->addFile($file, $relativeNameInZipFile);
        }

        $zip->close();
  
        return response()->download($fileName);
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
         
          $patchesOrderId = Patches::where('id',$request->order_id)->first();
  
            $input['order_price']  = $request->order_price;
  
            $patchesOrderId->update($input);
        
        return redirect()->route('patches');
    }

}
