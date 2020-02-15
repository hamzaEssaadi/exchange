<?php

use App\Client;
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

        $client=new Client();
        $client->name='ahmed';
        $client->tel='000000054545';
        $client->city='paris';
        $client->email='ahmed@gmail.com';
        $client->password=\Illuminate\Support\Facades\Hash::make('secret');
        $client->save();

    }
}
