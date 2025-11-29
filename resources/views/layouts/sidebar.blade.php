<div class="w-64 bg-white shadow-md fixed inset-y-0">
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
