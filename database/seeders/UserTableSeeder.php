<?php

namespace Database\Seeders;

use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash as FacadesHash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            ['name' => 'Admin User',
            'email' => 'admin@example.com',
            'password'=>Hash::make('123456789'),
            'photo'=>null,
            'phone'=> '1234567890',
            'address'=> '123 Admin St, City, Country',
            'role' => 'admin',
            'status' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        ['name' => 'Instructor User',
            'email' => 'instructor@example.com',
            'password' => Hash::make('123456789'),
            'photo'=>null,
            'phone'=> '1234567890',
            'address'=> '123 Instructor St, City, Country',
            'role' => 'instructor',
            'status' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        ['name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => Hash::make('123456789'),
            'photo'=>null,
            'phone'=> '1234567890',
            'address'=> '123 Regular St, City, Country',
            'role' => 'regular',
            'status' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ],
            
    ]);
    }
}
