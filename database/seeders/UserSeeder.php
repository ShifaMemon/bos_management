<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::create([
            'name'     => 'BOS Management',
            'email'    => 'bosmanagement@maildrop.cc',
            'password' => Hash::make('123456'),
        ]);
        User::create([
            'name'     => 'Shifa Memon',
            'email'    => 'shifamemon@mailinator.com',
            'password' => Hash::make('123456'),
        ]);
        User::create([
            'name'     => 'John Deo',
            'email'    => 'john@mailinator.com',
            'password' => Hash::make('123456'),
        ]);
        User::create([
            'name'     => 'Harsh Raval',
            'email'    => 'harshraval@maildrop.cc',
            'password' => Hash::make('123456'),
        ]);
        User::create([
            'name'     => 'Avika Kaur',
            'email'    => 'avikakaur@maildrop.cc',
            'password' => Hash::make('123456'),
        ]);
    }
}
