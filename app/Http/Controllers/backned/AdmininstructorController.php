<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdmininstructorController extends Controller
{
    public function index()
    {
        $all_instructor = User::where('role','instructor')->latest()->get();
     return view('backned.admin.instructor.index',compact('all_instructor'));   
    }

    public function instructorActive()
    {
        $all_instructor = User::where('role','instructor')->where('status', '1')->latest()->get();
        return view('backned.admin.instructor.active',compact('all_instructor'));
    }

    public function updateStatus(Request $request)
    {
        $user = User::find($request->user_id);
        $user->status = $request->status;
        $user->save();

        return response()->json(['success'=>'Status change successfully.']);
    }
}
