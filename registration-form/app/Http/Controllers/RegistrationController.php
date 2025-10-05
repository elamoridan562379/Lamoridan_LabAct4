<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    
    public function showForm()
    {
        return view('register');
    }

    
    public function submitForm(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|unique:registrations,email',
            'phone'      => 'nullable|regex:/^\+?[0-9]{7,15}$/',
            'address'    => 'nullable|string|max:255',
            'password'   => 'required|string|min:6|confirmed',
        ]);

        
        $registration = Registration::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'address'    => $validated['address'] ?? null,
            'password'   => Hash::make($validated['password']),
        ]);

       
        $submitted = $registration->only(['id','first_name','last_name','email','phone','address']);

        return redirect()->route('register.success')->with('submitted', $submitted);
    }

    // Display success page
    public function success()
    {
        $data = session('submitted');

        if (!$data) {
            return redirect()->route('register.form')
                ->with('error', 'No submitted data found. Please fill the form first.');
        }

        return view('success', ['data' => $data]);
    }
}
