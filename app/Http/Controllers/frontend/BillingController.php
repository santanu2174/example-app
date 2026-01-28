<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\BillingRequest;
use App\Services\BillingService;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    protected $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function storeBilling(BillingRequest $request)
    {
        $this->billingService->storeBillingDetails($request->validated());

        return redirect()->back()->with('success', 'Billing details saved successfully!');
    }
}
