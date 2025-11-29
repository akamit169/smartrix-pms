<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HotelRequest;
use App\Models\Role;

class HotelRequestController extends Controller
{
    public function index()
    {
        return view('admin.hotelRequest.index');
    }

    public function list()
    {
        $hotelRequests = HotelRequest::all();
        return view('admin.hotelRequest.partials.table', compact('hotelRequests'));
    }

    public function roles()
    {
        return response()->json(Role::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        $hotelRequest = HotelRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role_id' => $validated['role_id'],
        ]);

        return response()->json(['message' => 'Hotel Request created successfully', 'data' => $hotelRequest]);
    }

    public function show($id)
    {
        return HotelRequest::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $hotelRequest = HotelRequest::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        $hotelRequest->name = $validated['name'];
        $hotelRequest->email = $validated['email'];
        $hotelRequest->role_id = $validated['role_id'];
        if (!empty($validated['password'])) {
            $hotelRequest->password = bcrypt($validated['password']);
        }
        $hotelRequest->save();

        return response()->json(['message' => 'Hotel Request updated successfully', 'data' => $hotelRequest]);
    }

    public function destroy($id)
    {
        HotelRequest::destroy($id);
        return response()->json(['message' => 'Hotel Request deleted successfully']);
    }
}
