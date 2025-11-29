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

    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center mb-3">
      
        <button id="btnAdd" class="btn btn-success btn-sm px-3 py-1">
            ➕ Add User
        </button>
    </div>
        <div id="usersTable">Loading users...</div>
    </div>

</div>


<!-- Modal -->
<div id="userModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5);">
   <div style="background:#fff; max-width:600px; margin:60px auto; padding:20px; position:relative;">
      <h4 id="modalTitle">Add User</h4>
      <form id="userForm">
         <input type="hidden" id="user_id">
         <label>Name</label>
         <input type="text" id="name" class="form-control mb-2" required>
         <label>Email</label>
         <input type="email" id="email" class="form-control mb-2" required>
         <label>Password <small id="pwdHelp">(required)</small></label>
         <input type="password" id="password" class="form-control mb-2">
         <label>Role</label>
         <select id="role_id" class="form-control mb-3"></select>
         <button type="submit" class="btn btn-success w-100">Save</button>
         <button type="button" id="btnClose" class="btn btn-secondary mt-2">Cancel</button>
      </form>
      <button id="modalX" style="position:absolute; right:10px; top:10px;">X</button>
   </div>
</div>  
{{-- Route variables for JS --}}
<script>
   window.USER_ROUTES = {
       list: "{{ route('admin.users.list') }}",
       roles: "{{ route('admin.users.roles') }}",
       store: "{{ route('admin.users.store') }}",
       show: "{{ url('admin/users') }}/",
       update: "{{ url('admin/users') }}/",
       destroy: "{{ url('admin/users') }}/",
       csrf: "{{ csrf_token() }}"
   };
</script>


@push('scripts')
<script src="{{ asset('js/users.js') }}"></script>
@endpush
@endsection