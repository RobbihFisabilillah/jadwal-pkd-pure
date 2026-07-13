<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['id' => 'emp_1', 'name' => 'Habibi', 'phone' => '081200000001', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_2', 'name' => 'Amaludin', 'phone' => '081200000002', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_3', 'name' => 'Arifki', 'phone' => '081200000003', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_4', 'name' => 'Fahrozi', 'phone' => '081200000004', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_5', 'name' => 'Erland', 'phone' => '081200000005', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_6', 'name' => 'Heriana', 'phone' => '081200000006', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_7', 'name' => 'Yudi', 'phone' => '081200000007', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_8', 'name' => 'Gustav', 'phone' => '081200000008', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_9', 'name' => 'Edi Gunawan', 'phone' => '081200000009', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_10', 'name' => 'Nurul', 'phone' => '081200000010', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_11', 'name' => 'iwan s', 'phone' => '081200000011', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ['id' => 'emp_12', 'name' => 'Ronal', 'phone' => '081200000012', 'joinedDate' => '2025-01-01', 'status' => 'aktif', 'deletedAt' => null],
            ];
        Employee::insert($employees);
    }
}