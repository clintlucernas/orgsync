<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountPortalCredential;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AccountPortalController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:account_portal_credentials,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        AccountPortalCredential::create([
            'organization_name' => $validated['organization_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Send email notification with login credentials
        Mail::send([], [], function ($message) use ($validated) {
            $message->to($validated['email'])
                ->subject('Organization Account Created Successfully!')
                ->setBody(
                    "Dear {$validated['organization_name']},<br><br>" .
                    "Your organization account has been successfully created in the OrgSync+ system!<br><br>" .
                    "<b>Login Credentials:</b><br>" .
                    "Email: {$validated['email']}<br>" .
                    "Password: {$validated['password']}<br><br>" .
                    "You may now proceed to the accreditation page login.",
                    'text/html'
                );
        });

        return redirect()->back()->with('success', 'Organization account created successfully!');
    }
}
