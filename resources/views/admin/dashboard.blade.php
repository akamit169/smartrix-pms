@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    <div class="w-64 bg-white shadow-md">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold text-gray-800">Admin Panel</h1>
        </div>

        <nav class="mt-6">
            <ul>
                <li class="px-6 py-3 hover:bg-gray-200">
                    <a href="{{ route('admin.users.index') }}" class="text-gray-700 font-medium flex items-center">
                        👤 User List
                    </a> 
                </li>
                <li class="px-6 py-3 hover:bg-gray-200">
                    <a href="{{ route('admin.hotelRequest.index') }}" class="text-gray-700 font-medium flex items-center">
                        🏨 Hotel Requests
                    </a>
                </li>
               
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8">
        <div class="bg-white p-6 rounded-md shadow">
            <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
            <p>Welcome, <strong>{{ auth()->user()->name }}</strong></p>
            <p class="mt-2 text-gray-600">Use the sidebar to manage Users and Hotel Requests.</p>
        </div>
    </div>
</div>
@endsection