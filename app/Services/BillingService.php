<?php

namespace App\Services;

use App\Models\BillingDetails;
use Illuminate\Support\Facades\Auth;

class BillingService
{
    /**
     * Store billing details.
     *
     * @param array $data
     * @return BillingDetails
     */
    public function storeBillingDetails(array $data)
    {
        return BillingDetails::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
            ]
        );
    }
}
