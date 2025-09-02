<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
    */
    public function run(): void
    {
        User::factory()->student()->create(['email'=>'student@gmail.com', 'password'=>11111111,'name'=>'student']); // one student
        User::factory()->student()->create(['email'=>'student1@gmail.com', 'password'=>11111111,'name'=>'student1']); // one student
        User::factory()->student()->create(['email'=>'student2@gmail.com','class'=>'9','password'=>11111111,'name'=>'student2']); // one student
        User::factory()->teacher()->create(['email'=>'teacher@gmail.com', 'password'=>11111111,'name'=>'teacher']); // 5 teachers
        User::factory()->admin()->create(['email'=>'admin@gmail.com', 'password'=>11111111,'name'=>'admin']); // one admin

        Quiz::factory()->create([
            'title' => 'JavaScript',
            'content' => 'A quiz on the basics of JS.',
            'class' => '7',
        ]);
        Quiz::factory()->create([
            'title' => 'PHP',
            'content' => 'A quiz on the basics of PHP.',
            'class' => '8',
        ]);

        // loop through every quiz
        Quiz::all()->each(function ($quiz) {

            // create 10 questions for this quiz
            Question::factory(10)
                ->create(['quiz_id' => $quiz->id])
                ->each(function ($question) {

                    // make 4 options
                    $options = Option::factory(4)->make();

                    // randomly pick one as correct
                    $options->random()->correct_option = true;

                    // save them
                    $question->options()->saveMany($options);
                });
        });


    }
}
