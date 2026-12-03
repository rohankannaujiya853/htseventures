<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Admin User
        User::create([
            'SponsorId'     => null,
            'SponsorIdname' => null,
            'memberId'      => 'HT001',
            'name'          => 'Admin',
            'email'         => 'admin@example.com',
            'password'      => Hash::make('ht1234'),
            'backup_password' => 'ht1234',
            'role'          => 'admin',
            'package'       => 'default',
            'status'        => 'active',
        ]);

        // ✅ Member User
        User::create([
            'SponsorId'     => null,
            'SponsorIdname' => null,
            'memberId'      => 'HT002',
            'name'          => 'First Student',
            'email'         => 'member@example.com',
            'password'      => Hash::make('ht1234'),
            'backup_password' =>  'ht1234',
            'role'          => 'member',
            'package'       => 'basic',
            'status'        => 'active',
        ]);
    }
}
