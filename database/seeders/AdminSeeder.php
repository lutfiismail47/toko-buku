<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ["username" => "admin"],
            [
                "name" => "Administrator Pustaka Ilmu",
                "password" => Hash::make("admin123"), // Ganti sebelum deploy
            ],
        );
    }
}
