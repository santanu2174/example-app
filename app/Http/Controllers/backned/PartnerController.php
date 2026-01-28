<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partners = Partner::latest()->get();
        return view('backned.admin.partner.index', compact('partners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backned.admin.partner.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $image = $request->file('image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('upload/partner_images'), $name_gen);
        $save_url = 'upload/partner_images/' . $name_gen;

        Partner::insert([
            'name' => $request->name,
            'image' => $save_url,
            'created_at' => \Carbon\Carbon::now(),
        ]);

        $notification = array(
            'message' => 'Partner Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.partner.index')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $partner = Partner::findOrFail($id);
        return view('backned.admin.partner.edit', compact('partner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $partner = Partner::findOrFail($id);

        if ($request->file('image')) {
            $image = $request->file('image');
            @unlink(public_path($partner->image));
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('upload/partner_images'), $name_gen);
            $save_url = 'upload/partner_images/' . $name_gen;

            $partner->update([
                'name' => $request->name,
                'image' => $save_url,
            ]);
        } else {
            $partner->update([
                'name' => $request->name,
            ]);
        }

        $notification = array(
            'message' => 'Partner Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.partner.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $partner = Partner::findOrFail($id);
         @unlink(public_path($partner->image));
         $partner->delete();

         $notification = array(
            'message' => 'Partner Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
