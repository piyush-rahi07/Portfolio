<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:180',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|max:2000',
            'phone' => 'nullable|string|max:30',
        ]);

        $message = ContactMessage::create($data);

        try {
            Mail::to(config('mail.from.address'))->send(new ContactReceived($message));
        } catch (\Throwable $exception) {
            // Mail may fail in local environment; saving the message is still useful.
        }

        return back()->with('success', 'Aapka message bhej diya gaya hai. Main jald hi aapse contact karoonga.');
    }
}
