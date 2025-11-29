<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //load tasks data from file
        $tasks = include database_path('seeders/data/tasklist.php');
        //get the adminUser id
        $adminUserId = User::where('email', 'admin@gmail.com')->value('id');
        //$adminUserId = User::where('email', 'admin@gmail.com')->get('id')->first()->id;

        //get all other user ids from User Model
        $userIds = User::where('email', '!=', 'admin@gmail.com')->pluck('id')->toArray();

        foreach($tasks as $index => &$task){
            //assigning first 2 tasks to admin user id
            if($index < 2){
                $task['user_id'] = $adminUserId;
            }else{
            //assigning other user id to each tasks
            $task['user_id']= $userIds[array_rand($userIds)];
            }

            //add timestamps
            $task['created_at'] = now();
            $task['updated_at'] = now();
        }

        unset($task); // prevent reference issues

        //insert job_listings
        DB::table('tasks')->insert($tasks);
        echo 'tasks are Created Successfully!.';
    }
}
