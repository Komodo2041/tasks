<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaskTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = DB::table('users')->insertGetId([
                'password' => Hash::make('lato'),
                'email' => 'kamis@gmail.com',
                'name' => 'arminio@banu.uno'
        ]);
        $userId2 =DB::table('users')->insertGetId([
                'password' => Hash::make('lato'),
                'email' => 'branso@abgmail.com',
                'name' => 'kabu@basnu.uno'
        ]);  
        $taskId = DB::table('tasks')->insertGetId([
                'user_id' => $userId,
                'title' => 'Draft na niebie',
                'body' => 'Da DA DA',
                'status' => 'in progress',
                'end' => '2025-07-01'
        ]);    
        $taskId2 = DB::table('tasks')->insertGetId([
                'user_id' => $userId,
                'title' => 'Lorem Ipsum',
                'body' => 'ifa tire sfdsd',
                'status' => 'in progress',
                'end' => '2025-07-10'
        ]);     
        DB::table('observers')->insertGetId([ 
                'user_id' => $userId2,
                'task_id' => $taskId2
        ]); 


    }
}
