<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insert([
            ['name'=>'admin','label'=>'Administrator','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'user','label'=>'User','created_at'=>now(),'updated_at'=>now()],
        ]);

        $adminRoleId = DB::table('roles')->where('name','admin')->value('id');

        User::create([
            'name'=>'Admin',
            'email'=>'admin@example.com',
            'password'=>Hash::make('password'),
            'role_id'=>$adminRoleId,
        ]);
    }
}
