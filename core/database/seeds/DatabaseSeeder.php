<?php

use App\User;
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
        // $this->call(UsersTableSeeder::class);
        $user=new User();
        $user->name='hamza';
        $user->email='hamzatrix2@gmail.com';
        $user->password=\Illuminate\Support\Facades\Hash::make('secret');
        $user->save();

    }
}
