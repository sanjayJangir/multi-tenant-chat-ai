<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder {
  /**
   * Run the database seeds.
   */
  public function run(): void {
    DB::table('companies')->insert([
      [
        'name' => 'Acme Corporation',
        'email' => 'contact@acme.com',
        'created_at' => now(),
        'updated_at' => now(),
      ],
      [
        'name' => 'Global Tech Solutions',
        'email' => 'info@globaltech.com',
        'created_at' => now(),
        'updated_at' => now(),
      ],
      // Add more companies as needed
    ]);
  }
}
