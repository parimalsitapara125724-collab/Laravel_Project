<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicBloodRequestRequest;
use App\Models\BloodRequest;
use App\Services\Notifier;

class PublicBloodRequestController extends Controller
{
    public function create()
    {
        return view('public.request-blood');
    }

    public function store(PublicBloodRequestRequest $request)
    {
        $data = collect($request->validated())->except(['consent', 'website'])->all();

        $bloodRequest = new BloodRequest($data);
        $bloodRequest->forceFill(['source' => 'Public'])->save(); // never fulfilled by a public form: only staff can do that

        Notifier::bloodRequestReceived($bloodRequest);

        return redirect()->route('public.blood.request')
            ->with('success', 'Your request was received. Reference: ' . $bloodRequest->request_code . '. Our team will contact you on the phone number you gave. For a life-threatening emergency please call the hospital or blood bank directly.');
    }
}
