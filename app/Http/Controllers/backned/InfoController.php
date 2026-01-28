<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use App\Http\Requests\InfoRequest;
use App\Models\InfoBox;

class InfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $first_info = InfoBox::where('id','1')->first();
        $second_info = InfoBox::where('id','2')->first();
        $third_info = InfoBox::where('id','3')->first();
      return view('backned.admin.info.index',compact('first_info', 'second_info', 'third_info'));
    }

   

    /**
     * Update the specified resource in storage.
     */
    public function update(InfoRequest $request, string $id)
    {
        InfoBox::updateOrCreate(
            ['id' => $id],
            $request->validated()
        );
        return redirect()->back()->with('success','InfoBox updated successfully');
    }

   
}
