<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
     {
        
        $roles = ['SuperAdmin', 'Admin', 'Member'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

       
        $companyId = DB::table('companies')->insertGetId([
            'name'       => 'Sembark Root',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        $userId = DB::table('users')->insertGetId([
            'name'       => 'Super Admin',
            'email'      => 'superadmin@sembark.test',
            'password'   => Hash::make('helloworld'),
            'company_id' => $companyId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        $user = \App\Models\User::find($userId);
        $user->assignRole('SuperAdmin');
    }
}
