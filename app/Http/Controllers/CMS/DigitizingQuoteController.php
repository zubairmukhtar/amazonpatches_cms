<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DigitizingQuote;
use DataTables;
use App\UserWeb;
use App\User;
use Illuminate\Support\Facades\Auth;
use App\DigitizingQuoteInbox;
use App\DigitizingQuoteInboxDetails;
use App\Mail\DigitizingQuoteOrder;
use File;
use ZipArchive;
use Digitizing;
use Mail;
class DigitizingQuoteController extends Controller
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

        return view('cms.digitizing_quote.index', $data);
    }

    public function datatable()
    {
        $roles = DigitizingQuote::with('users')->latest()->Select(['id', 'quote_name', 'user_id', 'status']);

        return DataTables::of($roles)->make(true);
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(DigitizingQuote $digitizingQuote)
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
            'digitizingQuotes' => $digitizingQuote
        ];
            
        return view('cms.digitizing_quote.show_quote_digitizing', $data);
    }

    public function download($id)
    {
        $digitizingQuoteOrder = DigitizingQuote::where('id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $digitizingQuoteOrder->id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = json_decode(DigitizingQuote::where('id', $id)->first()->image);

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


    public function digitizingQuoteMessage(Request $request)
    {
            
        $digitizingQuoteInbox = new DigitizingQuoteInbox();
        $digitizingQuoteInbox->order_id = $request->order_id;
        $digitizingQuoteInbox->quote_name = $request->quote_name;
        $digitizingQuoteInbox->width = $request->width;
        $digitizingQuoteInbox->height = $request->height;
        $digitizingQuoteInbox->quote_placement = $request->quote_placement;
        $digitizingQuoteInbox->order_fabric = $request->order_fabric;
        $digitizingQuoteInbox->status = $request->status;
        $digitizingQuoteInbox->to_user = $request->users;
        $digitizingQuoteInbox->from_user = Auth::user()->id;
        $digitizingQuoteInbox->instruction = $request->instruction;
        $digitizingQuoteInbox->save();

        if ($request->file_upload) {

            foreach ($request["file_upload"] as $value) {
                $digitizingQuoteInboxDetails = new DigitizingQuoteInboxDetails();
                $digitizingQuoteInboxDetails->digitizing_quotes_inbox_id = $digitizingQuoteInbox->id;
                $digitizingQuoteInboxDetails->file = $value;
                $digitizingQuoteInboxDetails->save();
            }

            $digitizingQuoteInbox['email'] = User::where('id',  $request->users)->first()->email;
            Mail::to($digitizingQuoteInbox['email'])->send(new DigitizingQuoteOrder($digitizingQuoteInbox));  

        }
        return redirect()->route('digitizing.quote');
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
