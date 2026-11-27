<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\PatchQuote;
use DataTables;
use App\User;
use Auth;
use App\UserWeb;
use App\PactchesQuoteSendToClient;
use File;
use ZipArchive;

class PatchesQuoteController extends Controller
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

        return view('cms.patches_quote.index', $data);
    }
    public function datatable()
    {
        $roles = PatchQuote::with('users')->latest()->Select(['id', 'patches_quote', 'user_id', 'status']);

        return DataTables::of($roles)->make(true);
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(PatchQuote $patchQuote)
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
            'patchQuotes' => $patchQuote
        ];

        return view('cms.patches_quote.show_quote_patches', $data);
    }

    public function dowload($id)
    {

        $patchQuoteOrder = patchQuote::where('id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $patchQuoteOrder->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = json_decode(patchQuote::where('id', $id)->first()->image);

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


    public function patchesQuoteSendToClient(Request $request)
    {
        $request->validate(
            [

                'patches_quote' => 'required',
                'width'         => 'required',
                'height'        => 'required',
                'embroidered'   => 'required',
                'iron'          => 'required',
                'quantity'      => 'required',
                'status'         => 'required',
                'instruction'   => 'required'
            ],
            [
                'status.required' => 'Status is Required',
            ]

        );

        $pactchesQuoteSendToClient = new PactchesQuoteSendToClient();
        $pactchesQuoteSendToClient->order_id = $request->order_id;
        $pactchesQuoteSendToClient->patches_quote = $request->patches_quote;
        $pactchesQuoteSendToClient->width = $request->width;
        $pactchesQuoteSendToClient->height = $request->height;
        $pactchesQuoteSendToClient->embroidered = $request->embroidered;
        $pactchesQuoteSendToClient->iron = $request->iron;
        $pactchesQuoteSendToClient->quantity = $request->quantity;
        $pactchesQuoteSendToClient->status = $request->status;
        $pactchesQuoteSendToClient->instruction = $request->instruction;
        $pactchesQuoteSendToClient->save();

        // if ($request->file_upload) {
        //     foreach ($request["file_upload"] as $value) {
        //         $digitizingQuoteInboxDetails = new DigitizingQuoteInboxDetails();
        //         $digitizingQuoteInboxDetails->digitizing_quotes_inbox_id = $digitizingQuoteInbox->id;
        //         $digitizingQuoteInboxDetails->file = $value;
        //         $digitizingQuoteInboxDetails->save();
        //     }
        // }
        return redirect()->back()->with('message', 'Patches Quote has been Successfully Send !');
       

    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        $digitizing = DigitizingQuote::findOrFail($request->deleteId);

        // apply your conditional check here
        if (false) {
            $response['error'] = 'This Digitizing quote has something assigned to it.';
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

        $digitizingQuote = DigitizingQuote::whereIn('id', $multiId);

        $response = $digitizingQuote->delete();

        return response()->json($response, 200);
    }
}
