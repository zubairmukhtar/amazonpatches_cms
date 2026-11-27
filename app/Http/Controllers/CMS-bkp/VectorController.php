<?php

namespace App\Http\Controllers\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\OrderShipped;
use App\User;
use Illuminate\Support\Facades\Mail;
use DataTables;
use App\Vector;
use App\VectorInbox;
use App\VectorOrderDetail;
use Auth;
use Illuminate\Support\Facades\Storage;
use App\UserWeb;
use App\VectorOrderRevision;
use App\Mail\VectorOrderMail;

class VectorController extends Controller
{


  public function index(Request $request)
  {
    //getCurrentMenuId used from helpers.php
    $menu_id = getCurrentMenuId($request);

    //getFrontEndPermissionsSetup used from helpers.php
    $data = getFrontEndPermissionsSetup($menu_id);

    return view('cms.vectors.index', $data);
  }

  public function datatable()
  {
    $roles = Vector::with('users')->OrderBy('created_at', 'DESC')->Select(['id', 'vector_name','order_price', 'user_id', 'status']);

    return DataTables::of($roles)->make(true);
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show(Vector $vector)
  {
    $user = Auth::user();
    if ($user->user_type == 1) {
      $users = User::where('user_type', '=', 0)->get();
    } else {
      $users = User::where('user_type', '=', 1)->get();
    }
    $webUsers = UserWeb::where('status', 1)->get();

    $data = [
      'users' => $users,
      'webUsers' => $webUsers,
      'vectors' => $vector->load('vectorOrderRevision')
    ];
   
    return view('cms.vectors.vector_order_view', $data);
  }


  public function download($id)
  {

      $vectorOrders = Vector::where('id', $id)->first();

      $zip = new \ZipArchive;
      $folderName = $vectorOrders->id;
      $fileName    =   $folderName . '.zip';

      if ($zip->open(($fileName), \ZipArchive::CREATE) === TRUE) {

          $url = config('yourstitchart.web_download_url');

          $vectorOrders = json_decode(Vector::where('id', $id)->first()->image);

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

  public function vectorDownloadRevision($id)
  {
           
      $vectorOrders = VectorOrderRevision::where('id', $id)->first();

      $zip = new \ZipArchive;
      $folderName = $vectorOrders->id;
      $fileName    =   $folderName . '.zip';

      if ($zip->open(($fileName), \ZipArchive::CREATE) === TRUE) {

          $url = config('yourstitchart.web_download_url');

          $vectorOrders = json_decode(VectorOrderRevision::where('id', $id)->first()->image);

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
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(Vector $vector, Request $request)
  {
    $data = [

      'vectors' => $vector

    ];

    return view('cms.vectors.edit', $data);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  { 
       

    $request->validate([
      'file' => 'required',
      'vector_name' => 'required',
      'width' => 'required',
      'height' => 'required',
      'color_type' => 'required',
      'order_fabric' => 'required',
      'order_fabric' => 'required',
      'instruction' => 'required',
  ]);
      $vectorInbox = new VectorInbox();
     $vectorInbox['order_id']    = $request->order_id;
      $vectorInbox['vector_name'] = $request->vector_name;
      $vectorInbox['width'] = $request->width;
      $vectorInbox['height'] = $request->height;
      $vectorInbox['color_type'] = $request->color_type;
      $vectorInbox['order_type'] = $request->order_type;
      $vectorInbox['order_fabric'] = $request->order_fabric;
      $vectorInbox['instruction'] = $request->instruction;
      $vectorInbox['to_user'] = $request->users;
      $vectorInbox['from_user'] = Auth::user()->id;
      if ($request->status) {
        $vectorInbox->status = $request->status;
      }
      $vectorInbox->save();
  
    foreach ($request["file"]  as  $key => $value) {
      $vectorOrderDetail = new  VectorOrderDetail;
      $vectorOrderDetail->file = $value;
      $vectorOrderDetail->vector_order_id = $vectorInbox->id;
      if ($request->compose_images == 1) {
        $vectorOrderDetail->compose_images = $request->compose_images;
        $vectorOrderDetail->file = $value;
      }
      $vectorOrderDetail->save();
      
      
      
    }
      $vectorInbox['email'] = User::where('id', $request->users)->first()->email;
      Mail::to($vectorInbox['email'])->send(new VectorOrderMail($vectorInbox));
      
    return redirect()->route('vector.inbox');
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

    $item = Vector::find($id);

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

    $vector = Vector::findOrFail($request->deleteId);

    // apply your conditional check here
    if (false) {
      $response['error'] = 'This Vector has something assigned to it.';
      return response()->json($response, 409);
    } else {
      $response = $vector->delete();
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

    $vectorOrder = Vector::whereIn('id', $multiId);

    $response = $vectorOrder->delete();

    return response()->json($response, 200);
  }

  public function vectorPrice(Request $request)
  {
        
        $vectorOrderId = Vector::where('id',$request->order_id)->first();

          $input['order_price']  = $request->order_price;

          $vectorOrderId->update($input);
      
      return redirect()->route('vector');
  }

}
