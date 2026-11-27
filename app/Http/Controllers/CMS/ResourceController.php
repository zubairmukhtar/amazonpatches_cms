<?php

namespace App\Http\Controllers\CMS;

use App\Category;
use App\Resource;
use App\ResourceMedia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DataTables;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {


        return view('cms.pages.resource.index');
    }

    public function datatable()
    {
        $resource = Resource::OrderBy('created_at', 'DESC')->Select(['id', 'heading', 'image', 'status']);

        return DataTables::of($resource)->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $data = [
            'isEdit' => false,
            'mf_category' => Category::where('status', 1)->get(),

        ];

        return view('cms.pages.resource.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        // Assign the image (icon) field
        $icon = is_array($request->image) ? $request->image[0] : $request->image;

        // Create a new Resource object
        $resource = new Resource();
        $resource->heading = $request->heading;
        $resource->image = $icon; // Assign the icon as a string
        $resource->save(); // Save the resource to the database

        if (!empty($request->input('category_ids'))) {
            foreach ($request->input('category_ids') as $index => $categoryId) {

                // Insert for file_input (image type)
                if (isset($request->file_input[$index])) {
                    $uploadedFile = $request->file_input[$index];

                    // Save the uploaded file to storage
                    $filePath = $uploadedFile->store('', 'public');

                    $resourceMedia = new ResourceMedia();
                    $resourceMedia->resource_id = $resource->id;
                    $resourceMedia->category_id = $categoryId;
                    $resourceMedia->type = 'image';
                    $resourceMedia->icon = $filePath;
                    $resourceMedia->link = null; // No link for image type
                    $resourceMedia->save();
                }

                // Insert for text_input (link type)
                if (isset($request->text_input[$index])) {
                    $resourceMedia = new ResourceMedia();
                    $resourceMedia->resource_id = $resource->id;
                    $resourceMedia->category_id = $categoryId;
                    $resourceMedia->type = 'link';
                    $resourceMedia->icon = null; // No icon for link type
                    $resourceMedia->link = $request->text_input[$index];
                    $resourceMedia->save();
                }
            }
        }

        // Respond with success
        return redirect()->route('resource');
    }




    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = [
            'isEdit' => true,
            'mf_category' => Category::where('status', 1)->get(),
            'resource' => Resource::with('resource_media')->findorFail($id)
        ];

        return view('cms.pages.resource.add', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Find the existing Resource
        $resource = Resource::findOrFail($id);

        // Update Resource fields
        $resource->heading = $request->heading;
        $icon = is_array($request->image) ? $request->image[0] : $request->image;
        $resource->image = $icon; // Update the icon
        $resource->save();

        // Retrieve existing ResourceMedia records
        $existingMedia = ResourceMedia::where('resource_id', $resource->id)->get();

        // Delete existing media to replace with updated ones
        foreach ($existingMedia as $media) {
            $media->delete();
        }

        // Handle new ResourceMedia entries
        if (!empty($request->input('category_ids'))) {
            foreach ($request->input('category_ids') as $index => $categoryId) {

                // Handle file_input (image type)
                if (isset($request->file_input[$index])) {
                    $uploadedFile = $request->file_input[$index];

                    // Save the uploaded file to storage
                    $filePath = $uploadedFile->store('', 'public');

                    $resourceMedia = new ResourceMedia();
                    $resourceMedia->resource_id = $resource->id;
                    $resourceMedia->category_id = $categoryId;
                    $resourceMedia->type = 'image';
                    $resourceMedia->icon = $filePath;
                    $resourceMedia->link = null; // No link for image type
                    $resourceMedia->save();
                }

                // Handle text_input (link type)
                if (isset($request->text_input[$index])) {
                    $resourceMedia = new ResourceMedia();
                    $resourceMedia->resource_id = $resource->id;
                    $resourceMedia->category_id = $categoryId;
                    $resourceMedia->type = 'link';
                    $resourceMedia->icon = null; // No icon for link type
                    $resourceMedia->link = $request->text_input[$index];
                    $resourceMedia->save();
                }
            }
        }

        // Respond with success
        return redirect()->route('resource');
    }

    public function status(Request $request)
    {

        $response['status'] = false;
        $response['message'] = 'Oops! Something went wrong.';

        $id = $request->input('id');
        $status = $request->input('status');

        $item = Resource::find($id);

        if ($item->update(['status' => $status])) {

            // form helpers.php
            logAction($request);

            $response['status'] = true;
            $response['message'] = 'Resource status updated successfully.';
            return response()->json($response, 200);
        }

        return response()->json($response, 409);
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {   
        $resource = Resource::findOrFail($request->id);
       
        // apply your conditional check here
        if (false) {
            $response['error'] = 'This resource has Cases assgined to it';
            return response()->json($response, 409);
        } else {

            ResourceMedia::where('resource_id', $request->id)->delete();

            $response = $resource->delete();
           
            // form helpers.php
            logAction($request);

            return response()->json($response, 200);
        }
    }
}
