<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Inbox;
use App\SendToClient;
use App\User;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;
use App\UserWeb;
use File;
use ZipArchive;
use App\InboxDetail;
use App\ClientFilesDetails;
use App\Mail\DigitizingInboxOrderMail;
use App\Mail\DigitizingCLientToSendOrderMail;
use Mail;
use App\Digitizing;
class DigitizingInboxController extends Controller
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
        return view('cms.digitizing.inbox', $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function datatable()
    {
        $roles = Inbox::where('to_user', Auth::id())->latest()->with(["from_user" => function ($query) {
            $query->select("id", "name");
        }]);
        return DataTables::of($roles)->make(true);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function SendInboxMessage(Request $request)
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
        $digitzingInbox->order_id = $request->order_id;
        $digitzingInbox->order_name = $request->order_name;
        $digitzingInbox->width = $request->width;
        $digitzingInbox->height = $request->height;
        $digitzingInbox->placement = $request->placement;
        $digitzingInbox->format = $request->format;
        $digitzingInbox->fabric = $request->fabric;
        $digitzingInbox->instruction = $request->instruction;
        $digitzingInbox->to_user = $request->users;
        $digitzingInbox->from_user = Auth::user()->id;
        $digitzingInbox->status = $request->status;
        $digitzingInbox->save();


        foreach ($request["file_upload"] as $value) {
            $digitzingInboxDetails = new InboxDetail;
            $digitzingInboxDetails->inbox_id = $digitzingInbox->id;
            $digitzingInboxDetails->file = $value;
            $digitzingInboxDetails->compose_images = 1;
            $digitzingInboxDetails->save();
        }

       $digitzingInbox['email'] = User::where('id', $request->users)->first()->email;
        Mail::to($digitzingInbox['email'])->send(new DigitizingInboxOrderMail($digitzingInbox));

        return redirect()->route('inbox');
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Inbox  $inbox)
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
            'digitizingInbox' =>  $inbox,
        ];

        return view('cms.digitizing.digitizing_inbox_view', $data);
    }

    /**
     * get the users 
     *
     * @param  str  $name
     * @return \Illuminate\Http\Response
     */
    public function getUsers()
    {
        return User::where('id', '!=', Auth::user()->id)->get();
    }

    public function getOrder(Request $request)
    {
        if ($request->orderId) {
            return Inbox::where('id', $request->orderId)->first();
        }
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function sendToClient(Request $request)
    {
           
        $sendToClient = new SendToClient;

        $sendToClient->order_id = $request->order_id;
        $sendToClient->order_name = $request->order_name;
        $sendToClient->width = $request->width;
        $sendToClient->height = $request->height;
        $sendToClient->placement = $request->placement;
        $sendToClient->format = $request->format;
        $sendToClient->fabric = $request->fabric;
        $sendToClient->instruction = $request->instruction;
        $sendToClient->status = $request->status;
        $sendToClient->order_status_revision = $request->order_status_revision;

        $sendToClient->save();


        foreach ($request["file_upload"]  as  $key => $value) {
            $clientFilesDetails = new  ClientFilesDetails;
            $clientFilesDetails->file = $value;
            $clientFilesDetails->client_files_id = $sendToClient->id;
            $clientFilesDetails->save();
        }

        $userId = Digitizing::where('id',$request->order_id)->first()->user_id;        
         $sendToClient['email'] = UserWeb::where('id',  $userId)->first()->email;
        Mail::to($sendToClient['email'])->send(new DigitizingCLientToSendOrderMail($sendToClient));
        return redirect()->route('inbox');
    }


    public function download($id)
    {

        $inbox = InboxDetail::where('inbox_id', $id)->first();

        $zip = new \ZipArchive;
        $folderName = $inbox->inbox_id;
        $fileName    =   $folderName . '.zip';

        if ($zip->open(($fileName), ZipArchive::CREATE) === TRUE) {

            $url = config('yourstitchart.web_download_url');

            $inboxFiles = InboxDetail::where('inbox_id', $id)->get();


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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        Inbox::where([['to_user', '=', Auth::user()->id], ['id', '=', $request->deleteId]])->first()->delete();
        return ["status" => true];
    }
}
