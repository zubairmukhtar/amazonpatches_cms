<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use App\Order;
use App\OrderItem;
use App\Customer;

class OrderController extends Controller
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

        return view('cms.orders.index', $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function datatable()
    {
        $order = Order::orderBy('created_at', 'desc')->select(['id', 'full_name', 'email', 'contact_number','price','quantity','created_at', 'status']);

        return DataTables::of($order)->make();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Order $order)
    {
        $data = [
            'orderId' => $order,
            'orderItems' => OrderItem::with('products.productDetails')->where('order_id', $order->id)->get(),
            'customerDetail' => Customer::where('id', $order->customer_id)->first(),
        ];
        return view('cms.orders.order_show', $data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $order = Order::findOrFail($request->id);

        if (false) {
            $response['error'] = 'This order has updated assgined to it';
            return response()->json($response, 409);
        } else {
            $response['order'] = $order->delete();
          
            // form helpers.php
            logAction($request);

            $response['success'] = 'The order has been deleted';
            return response()->json($response, 200);
        }
    }
}
