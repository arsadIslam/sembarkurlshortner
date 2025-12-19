<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Validation\Rules\Email;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'email'=>'superadmin@sembark.com',
            'name'=>'Super Admin',
            'role'=>'superadmin',
            'password'=>bcrypt('1234567890')

        ]);
    }
}
