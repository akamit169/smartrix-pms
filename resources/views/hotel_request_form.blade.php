@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    Hotel Request Form
</h2>
@endsection

@section('content')
<div class="max-w-4xl mx-auto mt-6 bg-white p-6 rounded-md shadow">

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex justify-center items-center py-10 px-4">
    <div class="bg-white shadow-2xl rounded-2xl w-full max-w-2xl p-8 animate__animated animate__fadeIn">
        
        <!-- Title -->
        <h2 class="text-3xl font-extrabold text-gray-800 text-center tracking-tight mb-6">
            🏨 Submit Your Hotel Request
        </h2>
        <p class="text-center text-gray-600 mb-8">
            Fill out the form below and our team will contact you shortly.
        </p>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-5 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('hotel.request.submit') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block font-semibold text-gray-700">Hotel Name</label>
                <input type="text" name="name" required class="mt-1 w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" placeholder="Enter hotel name">
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Email</label>
                <input type="email" name="email" required class="mt-1 w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" placeholder="example@email.com">
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Mobile</label>
                <input type="text" name="mobile" required class="mt-1 w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" placeholder="+91 9876543210">
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Address</label>
                <textarea name="address" rows="3" required class="mt-1 w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" placeholder="Full address"></textarea>
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Number of Rooms</label>
                <input type="number" name="rooms" required class="mt-1 w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" placeholder="e.g., 45">
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Website URL</label>
                <input type="url" name="website" class="mt-1 w-full border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" placeholder="https://www.hotelwebsite.com">
            </div>

            <button type="submit"
    class="w-full bg-blue-700 hover:bg-blue-800 text-white text-lg font-bold py-3 rounded-xl transition duration-300 shadow-md hover:shadow-2xl transform hover:-translate-y-0.5">
    Submit Request 🚀
</button>
        </form>

        <!-- Footer Info -->
        <p class="text-center mt-6 text-gray-500 text-sm">
            Need help? <a href="#" class="text-indigo-600 font-semibold hover:underline">Contact Support</a>
        </p>
    </div>
</div>
</div>
@endsection