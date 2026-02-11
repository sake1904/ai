<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\Group;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Администратор',
            'email' => 'admin@smartstudent.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $groups = collect([
            ['name' => 'ИС-101', 'description' => 'Информационные системы, 1 курс', 'is_active' => true],
            ['name' => 'ПО-202', 'description' => 'Программное обеспечение, 2 курс', 'is_active' => true],
            ['name' => 'КБ-303', 'description' => 'Кибербезопасность, 3 курс', 'is_active' => true],
            ['name' => 'МАТ-104', 'description' => 'Прикладная математика, 1 курс', 'is_active' => true],
            ['name' => 'ДИЗ-201', 'description' => 'Цифровой дизайн, 2 курс', 'is_active' => true],
        ])->map(fn ($data) => Group::create($data));

        $students = collect([
            ['name' => 'Алина Ким', 'external_id' => 'S1001', 'email' => 'alina.kim@uni.test', 'interests' => 'ИИ, дизайн, сообщества'],
            ['name' => 'Илья Петров', 'external_id' => 'S1002', 'email' => 'ilya.petrov@uni.test', 'interests' => 'Кибербезопасность, CTF'],
            ['name' => 'Диана Ахметова', 'external_id' => 'S1003', 'email' => 'diana.akhmetova@uni.test', 'interests' => 'Data Science, Python'],
            ['name' => 'Руслан Ермеков', 'external_id' => 'S1004', 'email' => 'ruslan.ermekov@uni.test', 'interests' => 'Backend, Laravel, DevOps'],
            ['name' => 'София Нур', 'external_id' => 'S1005', 'email' => 'sofia.nur@uni.test', 'interests' => 'UX, исследование, аналитика'],
            ['name' => 'Екатерина Титова', 'external_id' => 'S1006', 'email' => 'ekaterina.titova@uni.test', 'interests' => 'Frontend, React'],
            ['name' => 'Марсель Абдрахман', 'external_id' => 'S1007', 'email' => 'marsel.abdrahman@uni.test', 'interests' => 'ML Ops, Python'],
            ['name' => 'Дамир Садыков', 'external_id' => 'S1008', 'email' => 'damir.sadykov@uni.test', 'interests' => 'Mobile, Flutter'],
            ['name' => 'Жансая Турсын', 'external_id' => 'S1009', 'email' => 'zhansaya.tursyn@uni.test', 'interests' => 'Product, аналитика'],
            ['name' => 'Аскар Байсалов', 'external_id' => 'S1010', 'email' => 'askar.baysalov@uni.test', 'interests' => 'Криптография, сети'],
        ])->map(fn ($data) => Student::create($data));

        $groups[0]->students()->sync([
            $students[0]->id => ['joined_at' => Carbon::today()->subDays(10)],
            $students[3]->id => ['joined_at' => Carbon::today()->subDays(12)],
            $students[5]->id => ['joined_at' => Carbon::today()->subDays(5)],
        ]);

        $groups[1]->students()->sync([
            $students[1]->id => ['joined_at' => Carbon::today()->subDays(20)],
            $students[2]->id => ['joined_at' => Carbon::today()->subDays(18)],
            $students[7]->id => ['joined_at' => Carbon::today()->subDays(16)],
        ]);

        $groups[2]->students()->sync([
            $students[4]->id => ['joined_at' => Carbon::today()->subDays(8)],
            $students[8]->id => ['joined_at' => Carbon::today()->subDays(6)],
            $students[9]->id => ['joined_at' => Carbon::today()->subDays(9)],
        ]);

        foreach ($students as $student) {
            $days = random_int(1, 6);
            for ($i = 0; $i < $days; $i++) {
                AttendanceRecord::create([
                    'student_id' => $student->id,
                    'source' => 'seed',
                    'recognized_at' => Carbon::today()->subDays($i)->setTime(9 + $i, 15),
                    'payload' => [
                        'note' => 'Seeded attendance',
                    ],
                ]);
            }
        }
    }
}
