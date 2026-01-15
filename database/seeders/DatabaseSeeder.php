<?php

namespace Database\Seeders;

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
        $this->call([
           UsersTableSeeder::class,
           TicketStatusSeeder::class,
           TicketUrgencySeeder ::class,
           DepartmentSeeder::class,
           LanguageSeeder::class,
           SettingsSeeder::class,
           EmailTemplateSeeder::class,
           TagTableSeeder::class,
           CannedResponseTableSeeder::class,
           RolesSeeder::class,
    	   ActionPermissionSeeder::class,
    	   AnnouncementsSeeder::class
       ]);
    }
}
