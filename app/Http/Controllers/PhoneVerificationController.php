<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhoneRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\PhoneVerification;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PhoneVerificationController extends Controller
{
    public function requestOtp(PhoneRequest $request)
    {
        $phone = $request->input('phone');
        $user = $request->user();

        $otp = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = Carbon::now()->addMinutes(10);

        $pv = PhoneVerification::create([
            'user_id' => $user->id,
            'phone' => $phone,
            'otp' => $otp,
            'expires_at' => $expiresAt,
            'verified' => false,
        ]);

        // TODO: integrate real SMS provider. For dev, return OTP in response.
        return response()->json(['message' => 'OTP sent (dev-mode)', 'otp' => $otp], 201);
    }

    public function verifyOtp(VerifyOtpRequest $request)
    {
        $phone = $request->input('phone');
        $otp = $request->input('otp');
        $user = $request->user();

        $pv = PhoneVerification::where('phone', $phone)->where('user_id', $user->id)->latest()->first();
        if (! $pv) {
            return response()->json(['message' => 'OTP not requested'], 404);
        }

        if ($pv->verified) {
            return response()->json(['message' => 'Already verified']);
        }

        if (Carbon::now()->gt($pv->expires_at)) {
            return response()->json(['message' => 'OTP expired'], 422);
        }

        if (! hash_equals($pv->otp, $otp)) {
            return response()->json(['message' => 'Invalid OTP'], 422);
        }

        $pv->verified = true;
        $pv->save();

        // Optionally mark user phone_verified flag (if exists)
        if (method_exists($user, 'phone_verified')) {
            // no-op
        }

        return response()->json(['message' => 'Phone verified']);
    }
}
