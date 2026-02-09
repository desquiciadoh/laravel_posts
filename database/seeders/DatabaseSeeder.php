<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Сначала пользователи (если есть)
        // $this->call([
        //     UserSeeder::class,
        // ]);

        // Затем посты
        $this->call([
            PostsTableSeeder::class,
        ]);
    }
}
