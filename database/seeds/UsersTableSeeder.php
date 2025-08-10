<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'first_name' => 'ADMINISTRADOR',
            'last_name' => 'ADMINISTRADOR',            
            'email' => 'administrador@gmail.com',
            'name' => 'administrador',
            'password' => bcrypt('administrador'),
        ]);

        DB::table('permissions')->insert([
            'name' => 'USUARIO',
            'display_name' => 'USUARIO',
            'description' => 'USUARIO'
        ]);
        DB::table('permissions')->insert([
            'name' => 'INMUEBLE',
            'display_name' => 'INMUEBLE',
            'description' => 'INMUEBLE'
        ]);

        DB::table('permissions')->insert([
            'name' => 'CLIENTE',
            'display_name' => 'CLIENTE',
            'description' => 'CLIENTE'
        ]);
        DB::table('permissions')->insert([
            'name' => 'REPORTES',
            'display_name' => 'REPORTES',
            'description' => 'REPORTES'
        ]);

        DB::table('roles')->insert([
            'name' => 'ADMINISTRADOR',
            'display_name' => 'ADMINISTRADOR',
            'description' => 'ADMINISTRADOR'
        ]);
        DB::table('permission_role')->insert([
            'permission_id' => '1',
            'role_id' => '1'
        ]);

        DB::table('role_user')->insert([
            'user_id' => '1',
            'role_id' => '1'
        ]);

    }
}
