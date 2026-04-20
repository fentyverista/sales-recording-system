<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Schema::disableForeignKeyConstraints();
        // Role::truncate();
        // Schema::enableForeignKeyConstraints();

        // $data=[
        //   'Super Admin',
        //   'Admin',
        //   'Manager',
        // ];

        // foreach ($data as $value){
        //     Role::insert([
        //         'nama'=>$value,
        //         'flag'=>1,
        //         'created_at'=>now(),
        //         'updated_at'=>now(),
        //     ]);
        // }
    }
}
