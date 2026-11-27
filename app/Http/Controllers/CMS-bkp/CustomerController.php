<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\WebCustomer;
use DataTables;
class CustomerController extends Controller
{
   
    public function index(Request $request)
    {
        //getCurrentMenuId used from helpers.php
        $menu_id = getCurrentMenuId($request);

        //getFrontEndPermissionsSetup used from helpers.php
        $data = getFrontEndPermissionsSetup($menu_id);

        return view('cms.customers.customer',$data);
    }

    public function datatable()
    {
        $roles = WebCustomer::Select(['id', 'image', 'username', 'created_at','last_login_ip', 'status'])->latest();

        return DataTables::of($roles)->make(true);
    }

    public function create()
    {

        return view('cms.customers.add');
    }



    public function edit(WebCustomer $webCustomer)
    {
        $data = [

            'webcustomers' => $webCustomer
        ];

        return view('cms.customers.customer-edit', $data);
    }

    public function update(Request $request, WebCustomer $webCustomer)
    {
        $webCustomer->first_name    = $request->first_name;
        $webCustomer->last_name    = $request->last_name;
        $webCustomer->username    = $request->username;
        $webCustomer->company_name    = $request->company_name;
        $webCustomer->phone    = $request->phone;
        $webCustomer->Country = $request->Country;
        $webCustomer->save();

        return redirect()->route('customer');
    }
    public function show(WebCustomer $webCustomer)
    {
        $data = [

            'webCustomers' => $webCustomer
        ];
        return view('cms.customers.customer-view', $data);
    }
    public function status(Request $request)
    {
        $response['status'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $status = $request->input('status');

        $item = WebCustomer::find($id);

        if ($item->update(['status' => $status])) {

            $response['status'] = true;
            $response['message'] = 'User status updated successfully.';
            return response()->json($response, 200);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        $digitizing = WebCustomer::findOrFail($request->deleteId);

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
    public function destroyAll(Request $request)
    {
        $multiId = $request->ids;

        $webCustomer = WebCustomer::whereIn('id', $multiId);

        $response = $webCustomer->delete();

        return response()->json($response, 200);
    }
}
