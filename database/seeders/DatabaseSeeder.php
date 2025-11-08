<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $admin = User::where('email', 'admin@example.com')->first();

        if (!$admin) {
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
            ]);

            $this->command->info('Usuário administrador criado com sucesso!');
            $this->command->info('Email: admin@example.com');
            $this->command->info('Senha: password');
        } else {
            $this->command->info('Usuário administrador já existe!');
            $this->command->info('Email: admin@example.com');
            $this->command->info('Senha: password');
        }
    }
}
