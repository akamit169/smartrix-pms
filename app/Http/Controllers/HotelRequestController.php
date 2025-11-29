<?php

namespace App\Http\Controllers;

use App\Models\HotelRequest;
use Illuminate\Http\Request;

class HotelRequestController extends Controller
{
    public function index()
    {
        return view('hotel_request_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email',
            'mobile' => 'required',
            'address'=> 'required',
            'rooms'  => 'required|integer',
            'website'=> 'nullable|url',
        ]);

        HotelRequest::create($request->all());

        return redirect()->back()->with('success', 'Your request has been submitted successfully!');
    }
}