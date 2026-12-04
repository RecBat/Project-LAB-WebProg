<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Sinta Bella',
            'role' => 'admin',
            'username' => 'admin-Sinta',
            'address' => 'Jln. Tirtayasa Perum Bukit Palm Hijau Blok D/12',
            'email' => 'admin.sinta@tokapedia.com',
            'password' => 'admin123'
        ]);

        User::create([
            'name' => 'Miftah Rizka',
            'role' => 'admin',
            'username' => 'admin-Miftah',
            'address' => 'Jln. Urip Sumoharjo',
            'email' => 'admin.miftah@tokapedia.com',
            'password' => 'admin456'
        ]);

        User::create([
            'name' => 'Bila',
            'role' => 'member',
            'username' => 'member-Bila',
            'address' => 'Jln. Teuku Umar',
            'email' => 'member.bila@tokapedia.com',
            'password' => 'member123'
        ]);
    }
}
