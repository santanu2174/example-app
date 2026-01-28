<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Models\Subscriber;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;

class AdminController extends Controller
{
    public function login(){
        return view('backned.admin.login.index');
    }

    public function store(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function dashboard(){
        $total_orders = Order::count();
        $total_revenue = Payment::sum('amount');
        $total_students = User::where('role', 'user')->count();
        $total_instructors = User::where('role', 'instructor')->count();
        
        $recent_orders = Order::with('user', 'course', 'payment')->latest()->limit(10)->get();

        // Chart Data
        $payments = \App\Models\Payment::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $months = [];
        $month_sales = [];
        for ($i=1; $i <= 12; $i++) {
            $months[] = date('F', mktime(0, 0, 0, $i, 1));
            $month_sales[] = isset($payments[$i]) ? $payments[$i] : 0;
        }
        $months = json_encode($months);
        $month_sales = json_encode($month_sales);

        // Trending Courses
        $trending_courses = Order::select('course_id', DB::raw('count(*) as total'))
            ->groupBy('course_id')
            ->orderBy('total', 'desc')
            ->limit(4)
            ->with('course')
            ->get();

        return view('backned.admin.dashboard.index', compact('total_orders', 'total_revenue', 'total_students', 'total_instructors', 'recent_orders', 'months', 'month_sales', 'trending_courses'));
    }
    public function destroy(Request $request):RedirectResponse{
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
