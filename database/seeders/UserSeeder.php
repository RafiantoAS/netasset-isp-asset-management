<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'employee_id' => 'EMP-0001',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@netasset.id',
                'department' => 'Network Operations',
                'role' => 'Administrator',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0002',
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@netasset.id',
                'department' => 'Network Operations',
                'role' => 'Network Engineer',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0003',
                'name' => 'Siti Rahma',
                'email' => 'siti.rahma@netasset.id',
                'department' => 'IT',
                'role' => 'Asset Manager',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0004',
                'name' => 'Dimas Wijaya',
                'email' => 'dimas.wijaya@netasset.id',
                'department' => 'Engineering',
                'role' => 'Network Engineer',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0005',
                'name' => 'Rizky Maulana',
                'email' => 'rizky.maulana@netasset.id',
                'department' => 'IT',
                'role' => 'Technician',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0006',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@netasset.id',
                'department' => 'Engineering',
                'role' => 'Technician',
                'status' => 'inactive',
            ],
            [
                'employee_id' => 'EMP-0007',
                'name' => 'Nadia Putri',
                'email' => 'nadia.putri@netasset.id',
                'department' => 'Administration',
                'role' => 'Viewer',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0008',
                'name' => 'Arif Setiawan',
                'email' => 'arif.setiawan@netasset.id',
                'department' => 'Finance',
                'role' => 'Viewer',
                'status' => 'inactive',
            ],
            [
                'employee_id' => 'EMP-0009',
                'name' => 'Kevin Hartono',
                'email' => 'kevin.hartono@netasset.id',
                'department' => 'IT',
                'role' => 'Administrator',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0010',
                'name' => 'Yoga Ramadhan',
                'email' => 'yoga.ramadhan@netasset.id',
                'department' => 'Network Operations',
                'role' => 'Network Engineer',
                'status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            User::create([
                ...$user,
                'password' => 'password',
            ]);
        }
    }
}