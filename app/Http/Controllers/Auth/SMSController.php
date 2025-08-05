<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Twilio\Rest\Client;

class SMSController extends Controller {
    /**
     * Send an OTP to the user's phone number.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function SendSMS(Request $request): JsonResponse {
        $request->validate([
            'phone_number' => 'required',
        ]);

        $phoneNumber = $request->input('phone_number');

        $otp = rand(1000, 9999);

        $sid        = env("TWILIO_SID");
        $token      = env("TWILIO_AUTH_TOKEN");
        $sendNumber = env("TWILIO_PHONE_NUMBER");

        if (!$sid || !$token) {
            return response()->json(['message' => 'Twilio credentials are missing'], 500);
        }

        $twilio = new Client($sid, $token);

        $twilio->messages->create(
            $phoneNumber,
            [
                'body' => "Your OTP is: $otp",
                'from' => $sendNumber,
            ]
        );

        return response()->json(['message' => 'OTP sent successfully', 'otp' => $otp]);
    }
}
