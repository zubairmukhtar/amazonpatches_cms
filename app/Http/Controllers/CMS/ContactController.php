<?php

namespace App\Http\Controllers\CMS;

use App\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DataTables;
class ContactController extends Controller
{
    public function index(Request $request)
    {
        //getCurrentMenuId used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        return view('cms.contact.index',$data);
    }

    public function datatable()
    {
        $roles = Contact::Select(['id', 'name', 'phone', 'email', 'message'])->latest();

        return DataTables::of($roles)->make(true);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyAll(Request $request)
    {
        $multiId = $request->ids;
        $webContact = Contact::whereIn('id', $multiId);
        $response = $webContact->delete();
        return response()->json($response, 200);
    }
}
