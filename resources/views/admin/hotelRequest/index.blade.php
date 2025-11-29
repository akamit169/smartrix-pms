@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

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

    <!-- Main content -->
    <div class="flex-1 p-6">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-xl font-semibold">Hotel Requests</h3>
            <button id="btnAdd" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create Request</button>
        </div>
        <div id="" class="bg-white p-4 shadow rounded">
            Hotel Request List...
        </div>
    </div>
</div>

<!-- Modal -->
<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded shadow-lg relative max-w-lg w-full">
        <h4 id="modalTitle" class="text-lg font-semibold mb-4">Add User</h4>
        <form id="userForm">
            <input type="hidden" id="user_id">
            <label class="block mb-1">Name</label>
            <input type="text" id="name" class="border rounded w-full mb-2 p-2" required>
            <label class="block mb-1">Email</label>
            <input type="email" id="email" class="border rounded w-full mb-2 p-2" required>
            <label class="block mb-1">Password <small id="pwdHelp">(required)</small></label>
            <input type="password" id="password" class="border rounded w-full mb-2 p-2">
            <label class="block mb-1">Role</label>
            <select id="role_id" class="border rounded w-full mb-3 p-2"></select>
            <button type="submit" class="bg-green-600 text-white w-full py-2 rounded hover:bg-green-700">Save</button>
            <button type="button" id="btnClose" class="mt-2 w-full py-2 rounded border bg-gray-200 hover:bg-gray-300">Cancel</button>
        </form>
        <button id="modalX" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 font-bold">X</button>
    </div>
</div>

{{-- Route variables for JS --}}
<script>
    window.HOTEL_ROUTES = {
        list: "{{ route('admin.hotelRequest.list') }}",
        roles: "{{ route('admin.hotelRequest.roles') }}",
        store: "{{ route('admin.hotelRequest.store') }}",
        show: "{{ url('admin/hotelRequest') }}/",
        update: "{{ url('admin/hotelRequest') }}/",
        destroy: "{{ url('admin/hotelRequest') }}/",
        csrf: "{{ csrf_token() }}"
    };
</script>
@push('scripts')
<script src="{{ asset('js/hotelRequest.js') }}"></script>
@endpush
@endsection
@endsection
