<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
                [
                    'name'=>'Operator',
                    'username'=>'1.operator',
                    'role'=>'operator',
                    'password'=>bcrypt('123456')
                ],
                [
                    'name'=>'Supervisor',
                    'username'=>'2.supervisor',
                    'role'=>'supervisor',
                    'password'=>bcrypt('123456')
                ],
                [
                    'name'=>'Manager',
                    'username'=>'3.Manager',
                    'role'=>'manager',
                    'password'=>bcrypt('123456')
                ],
                [
                    'name'=>'hrd',
                    'username'=>'4.hrd',
                    'role'=>'hrd',
                    'password'=>bcrypt('123456')
                ],
        ];
        foreach($userData AS $key => $val){
            User::create($val);
        };
    }
}
