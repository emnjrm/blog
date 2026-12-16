<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Status;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $active = Status::create(['name' => 'Active']);
        $inactive = Status::create(['name' => 'Inactive']);

        foreach (['Laravel', 'PHP', 'Tutorial'] as $name) {
            Category::create(['name' => $name]);
        }

        foreach (['eloquent', 'beginner', 'tips', 'database'] as $name) {
            Tag::create(['name' => $name]);
        }

        $juan = User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'status_id' => $active->id,
        ]);

        $maria = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'status_id' => $active->id,
        ]);

        User::create([
            'name' => 'Ana Reyes',
            'email' => 'ana@example.com',
            'status_id' => $inactive->id,
        ]);

        $blog = Blog::create([
            'user_id' => $juan->id,
            'category_id' => 1,
            'title' => 'Eloquent relationships',
            'description' => 'Paliwanag ng hasMany at belongsTo',
            'body' => '<p>Ang hasMany ay nasa parent model.</p>',
        ]);
        $blog->tags()->attach([1, 2]);

        Blog::create([
            'user_id' => $maria->id,
            'category_id' => 2,
            'title' => 'Tips sa Laravel',
            'description' => 'Mga tips para sa mas malinis na code',
            'body' => '<p>Gamitin ang tamang pangalan.</p>',
        ]);
    }
}