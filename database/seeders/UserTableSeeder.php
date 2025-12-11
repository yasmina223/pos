<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;




class UserTableSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user= \App\Models\User::create([
            'first_name'=>'super',
            'last_name'=>'admin',
            'email'=>'admin@admin.com',
            'password'=>bcrypt('123456789'),

        ]);
        // $user->attachRole('super_admin');
        $user->addRole('super_admin');
    }
}
