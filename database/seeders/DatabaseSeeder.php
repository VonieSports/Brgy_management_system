<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

         $this->call(RoleSeeder::class);

            $this->call([
                RoleSeeder::class
            ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
            'name'     => 'Admin',
            'password' => Hash::make('admin123'),
            'role'     => UserRole::ADMIN->value, 
            ]
        );
        $admin->assignRole('admin');


        $employee = User::firstOrCreate(
            ['email' => 'employee@gmail.com'],
            [
            'name'     => 'Employee',
            'password' => Hash::make('employee123'),
            'role'     => UserRole::EMPLOYEE->value,
            ]
        );
        
        $employee->assignRole('employee');
    }
}
