<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([

            
                'name' => 'tareq ramadan',
                'email' => 'tareqr803@gmail.com',
                'password' => Hash::make('1234'),
                'phone_number' => '963991046426',
        ]);
      
            DB::table('users')->insert([
                'name' => 'System Admin',
                'email' => 'sysr8663@',
                'password' => Hash::make('password'),
                'phone_number' => '963937832449',
            ]);


          
       
    }
}
