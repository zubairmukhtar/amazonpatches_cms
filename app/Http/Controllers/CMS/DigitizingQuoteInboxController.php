<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DigitizingQuoteInbox;
use App\DigitizingQuoteInboxDetails;
use App\DigitizingQuoteSendToClient;
use DataTables;
use App\UserWeb;
use Illuminate\Support\Facades\Auth;
use File;
use ZipArchive;
use Digitizing;
use App\User;
use App\Mail\DigitizingQuoteInboxs;
use App\DigitizingQuote;
use Mail;

class DigitizingQuoteInboxController extends Controller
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

        return view('cms.digitizing_quote.digitizing_quote_inbox', $data);
    }

    public function datatable()
    {
        $roles = DigitizingQuoteInbox::with('users')->where('to_user', Auth::id())->latest()->with(["from_user" => function ($query) {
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
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function digitizingQuoteInboxMessage(Request $request)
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
                $digitizingQuoteInboxDetails->compose_image = $request->compose_image;
                $digitizingQuoteInboxDetails->save();
            }
        }
        $digitizingQuoteInbox['email'] = User::where('id',  $request->users)->first()->email;
        Mail::to($digitizingQuoteInbox['email'])->send(new DigitizingQuoteInboxs($digitizingQuoteInbox));
        return redirect()->route('digitizing.quote.inbox');
    }


    public function digitizingQuoteClient(Request $request)
    {


        $digitizingQuoteSendToClient = new DigitizingQuoteSendToClient();
        $digitizingQuoteSendToClient->order_id = $request->order_id;
        $digitizingQuoteSendToClient->quote_name = $request->quote_name;
        $digitizingQuoteSendToClient->width = $request->width;
        $digitizingQuoteSendToClient->height = $request->height;
        $digitizingQuoteSendToClient->quote_placement = $request->quote_placement;
        $digitizingQuoteSendToClient->order_fabric = $request->order_fabric;
        $digitizingQuoteSendToClient->status = $request->status;
        $digitizingQuoteSendToClient->instruction = $request->instruction;
        $digitizingQuoteSendToClient->save();


         $userId = DigitizingQuote::where('id', $request->order_id)->first()->user_id;
         $digitizingQuoteSendToClient['email'] = UserWeb::where('id',$userId)->first()->email;
        Mail::to($digitizingQuoteSendToClient['email'])->send(new DigitizingQuoteInboxs($digitizingQuoteSendToClient));

        return redirect()->route('digitizing.quote.inbox');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(DigitizingQuoteInbox $digitizingQuoteInbox)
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
            'digitizingQuoteInbox' => $digitizingQuoteInbox->load('digitizingQuoteInboxDetails'),
        ];


        return view('cms.digitizing_quote.show_digitizing_quote_inbox', $data);
    }


    public function download($id)
    {

        $digitizing_quotes_inbox_id = digitizingQuoteInboxDetails::where('digitizing_quotes_inbox_id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $digitizing_quotes_inbox_id->digitizing_quotes_inbox_id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = digitizingQuoteInboxDetails::where('digitizing_quotes_inbox_id', $id)->get();

            $files = [];
            foreach ($inboxFiles as $i => $value) {
                $files[$value->id] =  public_path('uploads/images/') . $value->file;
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        $digitizing = DigitizingQuoteInbox::findOrFail($request->deleteId);

        // apply your conditional check here
        if (false) {
            $response['error'] = 'This Digitizing quote Inbox has something assigned to it.';
            return response()->json($response, 409);
        } else {
            $response = $digitizing->delete();


            return response()->json($response, 200);
        }
    }
}
