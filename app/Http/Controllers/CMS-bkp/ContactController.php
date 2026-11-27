<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('cms.contacts.index');
    }

    public function datatable()
    {
        $roles = Contact::Select(['id', 'name', 'company_name', 'phone', 'email', 'message'])->latest();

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
