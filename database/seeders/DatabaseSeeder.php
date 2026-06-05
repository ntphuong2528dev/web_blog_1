<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */

        DB::table('users')->insert([

            [
                'userName' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'avatar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'userName' => 'user01',
                'email' => 'user@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'user',
                'avatar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        */

        DB::table('categories')->insert([

            [
                'categoryName' => 'Technology',
                'description' => 'Technology news and articles',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'categoryName' => 'Programming',
                'description' => 'Programming tutorials',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'categoryName' => 'Gaming',
                'description' => 'Gaming news',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'categoryName' => 'AI',
                'description' => 'Artificial Intelligence',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | TAGS
        |--------------------------------------------------------------------------
        */

        DB::table('tags')->insert([

            [
                'tagName' => 'Laravel',
                'description' => 'Laravel Framework',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'tagName' => 'PHP',
                'description' => 'PHP Language',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'tagName' => 'Technology',
                'description' => 'Technology tag',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'tagName' => 'Gaming',
                'description' => 'Gaming tag',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | POSTS
        |--------------------------------------------------------------------------
        */

        DB::table('posts')->insert([

            [
                'user_id' => 1,
                'category_id' => 1,
                'title' => 'New Technology Trends In 2026',
                'content' => 'Technology is growing rapidly with AI, cloud computing and robotics.',
                'thumbnail' => null,
                'viewCount' => 120,
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 1,
                'category_id' => 2,
                'title' => 'Laravel 12 Complete Guide',
                'content' => 'Laravel 12 introduces many modern features for web development.',
                'thumbnail' => null,
                'viewCount' => 85,
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 2,
                'category_id' => 3,
                'title' => 'Top 10 Games This Year',
                'content' => 'Many amazing games were released this year for PC and console.',
                'thumbnail' => null,
                'viewCount' => 40,
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | POST TAG
        |--------------------------------------------------------------------------
        */

        DB::table('post_tag')->insert([

            [
                'post_id' => 1,
                'tag_id' => 3,
            ],

            [
                'post_id' => 2,
                'tag_id' => 1,
            ],

            [
                'post_id' => 2,
                'tag_id' => 2,
            ],

            [
                'post_id' => 3,
                'tag_id' => 4,
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | COMMENTS
        |--------------------------------------------------------------------------
        */

        DB::table('comments')->insert([

            [
                'user_id' => 2,
                'post_id' => 1,
                'content' => 'Very useful article!',
                'likeCount' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_id' => 1,
                'post_id' => 2,
                'content' => 'Laravel is very powerful.',
                'likeCount' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}