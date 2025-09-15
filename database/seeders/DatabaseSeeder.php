<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $user = new User();
        $user->name = "testing user";
        $user->permission = 1;
        $user->email = "a@a.com";
        $user->password = bcrypt("a@a.com");
        $user->save();
    }
}
