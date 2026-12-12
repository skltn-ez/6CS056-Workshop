<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Seed sample students so pagination can be tested.
     */
    public function run(): void
    {
        $firstNames = ['Aarav', 'Sita', 'Ram', 'Gita', 'Hari', 'Anjali', 'Bikash', 'Priya', 'Suman', 'Nisha',
            'Rohan', 'Kriti', 'Manish', 'Asmita', 'Prakash', 'Sabina', 'Dipesh', 'Rina', 'Kiran', 'Pooja',
            'Sujan', 'Laxmi', 'Nabin', 'Srijana', 'Bibek'];
        $lastNames = ['Sharma', 'Thapa', 'Gurung', 'Shrestha', 'Karki'];

        foreach ($firstNames as $index => $firstName) {
            $lastName = $lastNames[$index % count($lastNames)];

            Student::updateOrCreate(
                ['email' => strtolower($firstName . '.' . $lastName) . '@example.com'],
                [
                    'name' => $firstName . ' ' . $lastName,
                    'phone' => '98' . str_pad((string) (10000000 + $index * 7919), 8, '0', STR_PAD_LEFT),
                    'address' => 'Kathmandu',
                ]
            );
        }
    }
}
