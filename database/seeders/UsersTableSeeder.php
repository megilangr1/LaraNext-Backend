<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Admin',
                'email' => 'admin@mail.com',
                'password' => Hash::make('admin123'),
                'roles' => ['MeGGi'],
                'nama_creator' => 'Generated'
            ],
            [
                'name' => 'Test',
                'email' => 'test@mail.com',
                'password' => Hash::make('test1234'),
                'roles' => ['Administrator'],
                'nama_creator' => 'Generated'
            ],
            [
                'name' => 'Operator',
                'email' => 'op@mail.com',
                'password' => Hash::make('test1234'),
                'roles' => ['Operator'],
                'nama_creator' => 'Generated'
            ],
        ];

        try {
            foreach ($data as $key => $value) {
                $roles = $value['roles'];
                unset($value['roles']);

                $user = User::where('email', '=', $value['email'])->first();
                if (!$user) {
                    $user = User::firstOrCreate($value);
                }

                $user->syncRoles($roles);
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
