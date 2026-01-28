<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Image;

class SettingController extends Controller
{
    public function SmtpSetting()
    {
        $settings = SiteSetting::pluck('value', 'key');
        return view('backned.setting.smtp_update', compact('settings'));
    }

    public function SmtpUpdate(Request $request)
    {
        $data = $request->validate([
            'mailer' => 'required',
            'host' => 'required',
            'port' => 'required',
            'username' => 'required',
            'password' => 'required',
            'encryption' => 'nullable',
            'from_address' => 'required',
            'api_key' => 'nullable',
            'secret_key' => 'nullable',
        ]);

        foreach($data as $key => $value){
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $notification = array(
            'message' => 'Smtp Setting Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function StripeSetting()
    {
        $settings = SiteSetting::pluck('value', 'key');
        $settings['stripe_key'] = env('STRIPE_KEY');
        $settings['stripe_secret'] = env('STRIPE_SECRET');
        return view('backned.setting.stripe_update', compact('settings'));
    }

    public function StripeUpdate(Request $request)
    {
        $data = $request->validate([
            'stripe_key' => 'required',
            'stripe_secret' => 'required',
        ]);

        foreach($data as $key => $value){
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        
        $this->setEnvValue('STRIPE_KEY', $request->stripe_key);
        $this->setEnvValue('STRIPE_SECRET', $request->stripe_secret);

        $notification = array(
            'message' => 'Stripe Setting Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
    
    public function GoogleSetting()
    {
        $settings = SiteSetting::pluck('value', 'key');
        $settings['google_client_id'] = env('GOOGLE_CLIENT_ID');
        $settings['google_client_secret'] = env('GOOGLE_CLIENT_SECRET');
        $settings['google_redirect'] = env('GOOGLE_REDIRECT_URI');
        
        return view('backned.setting.google_update', compact('settings'));
    }

    public function GoogleUpdate(Request $request)
    {
         $data = $request->validate([
            'google_client_id' => 'required',
            'google_client_secret' => 'required',
            'google_redirect' => 'required',
        ]);

        foreach($data as $key => $value){
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        
        $this->setEnvValue('GOOGLE_CLIENT_ID', $request->google_client_id);
        $this->setEnvValue('GOOGLE_CLIENT_SECRET', $request->google_client_secret);
        $this->setEnvValue('GOOGLE_REDIRECT_URI', $request->google_redirect);

        $notification = array(
            'message' => 'Google Setting Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function RazorPaySetting()
    {
        $settings = SiteSetting::pluck('value', 'key');
        $settings['razorpay_key'] = env('RAZORPAY_KEY');
        $settings['razorpay_secret'] = env('RAZORPAY_SECRET');
        return view('backned.setting.razorpay_update', compact('settings'));
    }

    public function RazorPayUpdate(Request $request)
    {
         $data = $request->validate([
            'razorpay_key' => 'required',
            'razorpay_secret' => 'required',
        ]);

        foreach($data as $key => $value){
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Update .env file
        $this->setEnvValue('RAZORPAY_KEY', $request->razorpay_key);
        $this->setEnvValue('RAZORPAY_SECRET', $request->razorpay_secret);

        $notification = array(
            'message' => 'Razorpay Setting Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
    
    public function setEnvValue($key, $value)
    {
        $path = app()->environmentFilePath();
        $env = file_get_contents($path);

        $old_value = env($key);

        if (strpos($env, $key) !== false) {
            $env = str_replace("{$key}={$old_value}", "{$key}={$value}", $env);
        } else {
            $env .= "\n{$key}={$value}\n";
        }

        file_put_contents($path, $env);
    }

}
