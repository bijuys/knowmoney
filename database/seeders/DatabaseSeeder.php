<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $u = User::create(['name' => 'Administrator', 'email' => 'admin@kpocket.app', 'password' => Hash::make('admin123')]);
        $u->forceFill(['role' => 'admin', 'active' => true])->save(); // CHANGE this password after first login
    }
}
