<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Studio;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        Studio::truncate();

        $studios = [
            [
                'name' => 'SoundLab Tomsk',
                'address' => 'г. Томск, ул. Бакунина, 67',
                'phone' => '+7 (3822) 555-01-01',
                'work_hours' => 'Пн-Сб: 10:00–22:00, Вс: 12:00–20:00',
                'lat' => 56.466091,
                'lng' => 84.966657,
                
                'description' => 'Профессиональная студия звукозаписи в центре Томска. Оборудование Neumann, SSL, Focusrite.',
                'image' => 'studio1.png',
            ],
            [
                'name' => 'BeatBox Studio',
                'address' => 'г. Томск, пр. Ленина, 82',
                'phone' => '+7 (3822) 555-02-02',
                'work_hours' => 'Ежедневно: 09:00–23:00',
                'lat' => 56.488686,
                'lng' => 84.947757,
                'description' => 'Студия для рэп-артистов и битмейкеров. Работаем с Autotune, FL Studio, Ableton.',
                'image' => 'studio2.png',
            ],
            [
                'name' => 'Wave Records',
                'address' => 'г. Томск, ул. Учебная, 50',
                'phone' => '+7 (3822) 555-03-03',
                'work_hours' => 'Пн-Пт: 11:00–21:00, Сб-Вс: 12:00–18:00',
                'lat' => 56.459104, 
                'lng' => 84.969145,
                'description' => 'Запись живых инструментов, сведение и мастеринг. Работаем с оркестрами и группами.',
                'image' => 'studio3.png',
            ],
            [
                'name' => 'Neon Sound',
                'address' => 'г. Томск, ул. Кирова, 31',
                'phone' => '+7 (3822) 555-04-04',
                'work_hours' => 'Ежедневно: 10:00–22:00',
                'lat' => 56.466091, 
                'lng' => 84.966657, 
                'description' => 'Современная студия с фокусом на электронную музыку и подкасты.',
                'image' => 'studio4.png',
            ],
            [
                'name' => 'Old School Studio',
                'address' => 'г. Томск, ул. Герцена, 44',
                'phone' => '+7 (3822) 555-05-05',
                'work_hours' => 'Пн-Сб: 12:00–20:00',
                'lat' => 56.472899, 
                'lng' => 84.970259,
                'description' => 'Винтажная студия для записи в стиле 90-х. Ламповая техника, аналоговая консоль.',
                'image' => 'studio5.png',
            ],
        ];

        foreach ($studios as $studio) {
            Studio::create($studio);
        }
    }
}