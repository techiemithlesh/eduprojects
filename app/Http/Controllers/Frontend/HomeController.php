<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\DemoRequest;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('user.pages.home');
    }

    public function booking(){
        return view('user.pages.booking');
    }

    public function demoSubmit(Request $request){
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|email',
            'phone'          => 'nullable|string|max:20',
            'organization'   => 'nullable|string|max:150',
            'role'           => 'nullable|string|max:50',
            'preferred_time' => 'nullable|date',
            'message'        => 'nullable|string|max:500',
        ]);

        DemoRequest::create($data);

        return back()->with('success', '✅ Thank you! Our team will contact you soon.');
    }
}
