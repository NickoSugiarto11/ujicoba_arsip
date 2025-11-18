<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // users
        User::create([
            'name'=>'Admin',
            'email'=>'admin@example.com',
            'password'=>Hash::make('password'),
            'role'=>'admin'
        ]);
        User::create([
            'name'=>'Petugas',
            'email'=>'petugas@example.com',
            'password'=>Hash::make('password'),
            'role'=>'petugas'
        ]);
        User::create([
            'name'=>'Pimpinan',
            'email'=>'pimpinan@example.com',
            'password'=>Hash::make('password'),
            'role'=>'pimpinan'
        ]);

        // categories
        Category::create(['name'=>'Surat Masuk','description'=>'Surat masuk ke instansi']);
        Category::create(['name'=>'Surat Keluar','description'=>'Surat keluar instansi']);
        Category::create(['name'=>'Nota Dinas','description'=>'Nota dinas internal']);
    }
}
