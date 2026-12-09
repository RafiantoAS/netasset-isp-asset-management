<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'employee_id' => 'EMP-0001',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@netasset.test',
                'department' => 'Network Operations',
                'role' => 'Administrator',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0002',
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@netasset.test',
                'department' => 'Network Operations',
                'role' => 'Network Engineer',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0003',
                'name' => 'Siti Rahma',
                'email' => 'siti.rahma@netasset.test',
                'department' => 'IT',
                'role' => 'Asset Manager',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0004',
                'name' => 'Dimas Wijaya',
                'email' => 'dimas.wijaya@netasset.test',
                'department' => 'Engineering',
                'role' => 'Network Engineer',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0005',
                'name' => 'Rizky Maulana',
                'email' => 'rizky.maulana@netasset.test',
                'department' => 'IT',
                'role' => 'Technician',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0006',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@netasset.test',
                'department' => 'Engineering',
                'role' => 'Technician',
                'status' => 'inactive',
            ],
            [
                'employee_id' => 'EMP-0007',
                'name' => 'Nadia Putri',
                'email' => 'nadia.putri@netasset.test',
                'department' => 'Administration',
                'role' => 'Viewer',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0008',
                'name' => 'Arif Setiawan',
                'email' => 'arif.setiawan@netasset.test',
                'department' => 'Finance',
                'role' => 'Viewer',
                'status' => 'inactive',
            ],
            [
                'employee_id' => 'EMP-0009',
                'name' => 'Kevin Hartono',
                'email' => 'kevin.hartono@netasset.test',
                'department' => 'IT',
                'role' => 'Administrator',
                'status' => 'active',
            ],
            [
                'employee_id' => 'EMP-0010',
                'name' => 'Yoga Ramadhan',
                'email' => 'yoga.ramadhan@netasset.test',
                'department' => 'Network Operations',
                'role' => 'Network Engineer',
                'status' => 'active',
            ],
        ];

        foreach ($users as $data) {
            $roleName = $data['role'];

            $roleExists = Role::where('name', $roleName)
                ->where('guard_name', 'web')
                ->exists();

            if (!$roleExists) {
                throw new \RuntimeException(
                    "Role {$roleName} belum tersedia. Jalankan RolePermissionSeeder terlebih dahulu."
                );
            }

            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            $isNewUser = !$user->exists;

            $user->fill($data);

            if ($isNewUser) {
                $user->password = Hash::make(Str::random(48));
            }

            $user->save();

            $user->syncRoles([$roleName]);
        }
    }
}
