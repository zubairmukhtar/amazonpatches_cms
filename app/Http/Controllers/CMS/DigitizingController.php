<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Digitizing;
use App\Mail\OrderShipped;
use App\User;
use Illuminate\Support\Facades\Mail;
use DataTables;
use Auth;
use App\Inbox;
use App\InboxDetail;
use Illuminate\Support\Facades\Storage;
use File;
use App\UserWeb;
use ZipArchive;
use App\DigitizingOrderRevision;
use App\Mail\DigitizingOrderMail;
use App\Jobs\DigitizingOrderEmailJob;

class DigitizingController extends Controller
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

        return view('cms.digitizing.digitizing', $data);
    }

    public function datatable()
    {
        $roles = Digitizing::with('users')->OrderBy('created_at', 'DESC')->Select(['id', 'order_name', 'order_price', 'user_id', 'status']);

        return DataTables::of($roles)->make(true);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Digitizing $digitizing)
    {
        $user = User::get();

        if (Auth::user()->user_type == 1) {
            $users =  $user->where('user_type', '=', 0);
        } else {
            $users =  $user->where('user_type', '=', 1);
        }
        $webUsers = UserWeb::where('status', 1)->get();

        $data = [
            'users' =>  $users,
            'webUsers' => $webUsers,
            'digitizings' =>  $digitizing->load('digitizingOrderRivising'),
        ];

        return view('cms.digitizing.digitizing_order_view', $data);
    }

    public function SendMessage(Request $request)
    {

        $request->validate([
            'file_upload' => 'required',
            'order_name' => 'required',
            'width' => 'required',
            'height' => 'required',
            'placement' => 'required',
            'format' => 'required',
            'fabric' => 'required',
            'instruction' => 'required',
        ]);

        $digitzingInbox = new Inbox;
        $digitzingInbox['order_id'] = $request->order_id;
        $digitzingInbox['order_name'] = $request->order_name;
        $digitzingInbox['width'] = $request->width;
        $digitzingInbox['height'] = $request->height;
        $digitzingInbox['placement'] = $request->placement;
        $digitzingInbox['format'] = $request->format;
        $digitzingInbox['fabric'] = $request->fabric;
        $digitzingInbox['instruction'] = $request->instruction;
        $digitzingInbox['to_user'] = $request->users;
        $digitzingInbox['from_user'] = Auth::user()->id;
        $digitzingInbox['status'] = $request->status;
        // $digitzingInbox['file'] = $request["file_upload"];

        $digitzingInbox->save();


        foreach ($request->file_upload as $value) {
            $digitzingInboxDetails = new InboxDetail;
            $digitzingInboxDetails['inbox_id'] = $digitzingInbox->id;
            $digitzingInboxDetails['file'] = $value;
            $digitzingInboxDetails->compose_images = 1;
            $digitzingInboxDetails->save();
        }
        $digitzingInbox['file'] = $request["file_upload"];
       
        $digitzingInbox['email'] = User::where('id', $request->users)->first()->email;
        Mail::to($digitzingInbox['email'])->send(new DigitizingOrderMail($digitzingInbox));

        return redirect()->route('digitizing');
    }

    public function digitizingOrderRevision($id)
    {

        $digitizingOrder = DigitizingOrderRevision::where('id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $digitizingOrder->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = json_decode(DigitizingOrderRevision::where('id', $id)->first()->image);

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

    public function download($id)
    {

        $digitizingOrder = Digitizing::where('id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $digitizingOrder->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = json_decode(Digitizing::where('id', $id)->first()->image);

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
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Digitizing $digitizing, Request $request)
    {
        $data = [

            'digitizings' => $digitizing

        ];

        return view('cms.digitizing.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Digitizing $digitizing)
    {

        if ($request->status) {
            $digitizing->status = $request->status;
            $digitizing->save();
        } else {
            $digitizing->order_name       = $request->order_name;
            $digitizing->width            = $request->width;
            $digitizing->height           = $request->height;
            $digitizing->order_placement  = $request->order_placement;
            $digitizing->required_format  = $request->order_placement;
            $digitizing->instruction      = $request->instruction;
            $digitizing->save();
        }
        return redirect()->route('digitizing');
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

        $item = Digitizing::find($id);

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
        $digitizing = Digitizing::findOrFail($request->deleteId);

        // apply your conditional check here
        if (false) {
            $response['error'] = 'This Digitizing has something assigned to it.';
            return response()->json($response, 409);
        } else {
            $response = $digitizing->delete();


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

        $digitizingOrder = Digitizing::whereIn('id', $multiId);

        $response = $digitizingOrder->delete();

        return response()->json($response, 200);
    }


    public function digitizingPrice(Request $request)
    {


        $digitizingOrderId = Digitizing::where('id', $request->order_id)->first();

        $input['order_price']  = $request->order_price;

        $digitizingOrderId->update($input);

        return redirect()->route('digitizing');
    }
}
