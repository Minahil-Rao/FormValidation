<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\FormSubmitted;

class FormController extends Controller
{
    public function show() {
        return view('form');
    }

    public function submit(Request $request) {
        // Validation
        $validated = $request->validate([
        'name'  => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required|digits_between:10,15',
        'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Fire Event
        event(new FormSubmitted($validated));

        return back()->with('success', 'Form submitted!');
    }
}