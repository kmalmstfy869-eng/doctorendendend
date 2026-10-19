<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Check Device Status
    |--------------------------------------------------------------------------
    */

    public function status(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url:https', 'max:1024'],
        ]);

        $subscription = $request->user()
            ->pushSubscriptions()
            ->where('endpoint', $data['endpoint'])
            ->first();

        /*
        |--------------------------------------------------------------------------
        | الجهاز موجود
        |--------------------------------------------------------------------------
        */

        if ($subscription) {

            return response()->json([
                'exists' => true,
                'active' => (bool) $subscription->is_active,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | الجهاز غير موجود
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'exists' => false,
            'active' => false,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Enable Device
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url:https', 'max:1024'],

            'keys.p256dh' => [
                'required',
                'string',
                'max:255',
            ],

            'keys.auth' => [
                'required',
                'string',
                'max:255',
            ],

            'contentEncoding' => ['nullable', 'in:aes128gcm,aesgcm'],
        ]);

        $user = $request->user();


        /*
        |--------------------------------------------------------------------------
        | البحث عن الجهاز
        |--------------------------------------------------------------------------
        */

        $subscription = $user->updatePushSubscription(
            $data['endpoint'],
            $data['keys']['p256dh'],
            $data['keys']['auth'],
            $data['contentEncoding'] ?? null
        );

        $subscription->is_active = true;
        $subscription->save();

        return response()->json([
            'success' => true,
            'active' => true,
            'subscription_id' =>
                $subscription->id,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Disable Device
    |--------------------------------------------------------------------------
    */

    public function disable(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url:https', 'max:1024'],
        ]);


        $subscription = $request->user()
            ->pushSubscriptions()
            ->where('endpoint', $data['endpoint'])
            ->first();


        /*
        |--------------------------------------------------------------------------
        | لو الجهاز موجود
        |--------------------------------------------------------------------------
        */

        if ($subscription) {

            $subscription->is_active = false;

            $subscription->save();

        }


        return response()->json([
            'success' => true,
            'active' => false,
        ]);
    }
}
