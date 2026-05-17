<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DataSekolahSeeder::class,
        ]);
        User::create([
            'name' => 'Super Admin SMKN 2',
            'username' => 'admin',
            'email' => 'admin@smkn2baleendah.sch.id',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);
    }
}
