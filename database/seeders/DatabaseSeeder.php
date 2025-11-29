<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //MySQL does not allow truncating a table that is referenced by a foreign key
        Schema::disableForeignKeyConstraints();
        //truncate tables
        DB::table('tasks')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();

        Schema::enableForeignKeyConstraints();

        $this->call(AdminSeeder::class);
        $this->call(RandomUserSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(TaskSeeder::class);
    }
}
