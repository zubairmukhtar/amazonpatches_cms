<?php

namespace App\Http\Controllers\CMS;

use App\CMS;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OurCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $cms = CMS::get();

         $data['comapny'] = $cms->where('type', 4)->first();
         $data['cms'] = CMS::where('type', 5)->first();

        
        return view('cms.pages.our_company.company', $data);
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
    public function companyUpdate(Request $request)
    {
        $cms = CMS::where('type', 4)->first();

        $cms->icon = $request->icon;
        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->save();

        return redirect()->route('our_company');
    }

    public function companyvisionUpdate(Request $request){

        $cms = CMS::where('type', 5)->first();

        $cms->icon = $request->icon;
        $cms->heading = $request->heading;
        $cms->text = $request->text;
        $cms->save();

        return redirect()->route('our_company');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
