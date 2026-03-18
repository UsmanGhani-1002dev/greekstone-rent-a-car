<?php

namespace Database\Seeders;

use App\Models\CmsGroups;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CmsGroups::create(['name' => 'Site Administrators' , 'permit' => 255]);
        CmsGroups::create(['name' => 'Site Managers' , 'permit' => 0]);
        CmsGroups::create(['name' => 'Staff' , 'permit' => 0]);
        CmsGroups::create(['name' => 'Privileged Users' , 'permit' => 0]);
        CmsGroups::create(['name' => 'Registered Users' , 'permit' => 0]);
    }
}
