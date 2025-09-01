<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(){
        return view('contact');
    }

    public function submitForm(Request $request){
        $data = $request->validate([
            
            'name' => 'required | string | max:100',
            'email' => 'required | email',
            'message' => 'required | string | max:500',
            'file' => 'nullable | file |max:4096',
        ]);

        // If file uploaded, store it and Save the file path in session
        if ($request->hasFile('file')) {

            $path = $request->file('file')->store('uploads', 'public');
            
            $data['file_path'] = $path;            
        }

        // Remove the actual file object before putting the form data into session
        unset($data['file']);

        // Save data into session [the session data is stored in database]
        session(['form_data' => $data]);

        // Redirect to completed page and set a cookie
        return redirect()->route('contact.confirmation')
                            ->withCookie(cookie('file_uploaded',  true, 60));

        
    }

    public function confirmation(){
        
        // If no form data in session, redirect back to contact page
        if (!session()->has('form_data')) {
            return redirect()->route('contact');
        }

        $formData = session('form_data');

        return view('welcome', compact('formData'));
    }
}