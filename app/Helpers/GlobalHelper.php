<?php
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Models\User;



//Instructor Approved via admin
if(!function_exists('isApprovedUser')){
    function isApprovedUser(){
        $user_id = Auth::id();
        return User::where('role', 'instructor')
        ->where('status','1')
        ->where('id',$user_id)
        ->first();
    }
}

//global use in category
if(!function_exists('getCategories')){
    function getCategories(){
        return Category::with('subcategory')->get();
    }
}


/* Set Sidebar active */

if(!function_exists('setSidebar')){
    function setSidebar(array $routes): ?String{
        foreach($routes as $route){
            if(request()->routeIs($route)){
                return "mm-active";
            }
        }
        return null;  
    }
}
