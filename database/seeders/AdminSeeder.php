<?php
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::create([
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin123'), // <-- hashed password
            'api_token' => null
        ]);
    }
}
