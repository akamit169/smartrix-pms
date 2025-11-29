<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    // returns JSON list for AJAX
    public function list()
    {
        $users = User::with('role')->orderBy('id','ASC')->get();
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'role_id'=>'nullable|exists:roles,id',
        ]);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        return response()->json(['message'=>'User created','user'=>$user]);
    }

    public function show(User $user)
    {
        return response()->json($user->load('role'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>['required','email', Rule::unique('users')->ignore($user->id)],
            'password'=>'nullable|min:6',
            'role_id'=>'nullable|exists:roles,id',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        return response()->json(['message'=>'User updated','user'=>$user]);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message'=>'User deleted']);
    }

    // helper to supply roles for create/edit forms
    public function roles()
    {
        return response()->json(Role::all());
    }
}
