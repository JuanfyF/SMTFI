<?php

namespace Tests\Feature;

use Tests\TestCase;

class MigrationTest extends TestCase
{
    public function test_database_seeder_file_exists(): void
    {
        $this->assertFileExists(
            app()->basePath('database/seeders/MigrationFromLegacySeeder.php')
        );
    }

    public function test_database_seeder_class_exists(): void
    {
        $this->assertTrue(
            class_exists(\Database\Seeders\MigrationFromLegacySeeder::class)
        );
    }

    public function test_database_seeder_has_run_method(): void
    {
        $seeder = new \Database\Seeders\MigrationFromLegacySeeder();
        $this->assertTrue(method_exists($seeder, 'run'));
    }

    public function test_migration_files_exist(): void
    {
        $migrations = [
            '2024_01_01_000001_create_admusuarios_table.php',
            '2024_01_01_000002_create_clientes_table.php',
            '2024_01_01_000003_create_referencias_table.php',
            '2024_01_01_000004_create_proveedores_table.php',
            '2024_01_01_000005_create_stock_table.php',
        ];

        foreach ($migrations as $file) {
            $path = app()->basePath('database/migrations/' . $file);
            $this->assertFileExists($path, "Migration {$file} should exist");
        }
    }

    public function test_artisan_is_callable(): void
    {
        $kernel = app()->make(\Illuminate\Contracts\Console\Kernel::class);
        $this->assertTrue(method_exists($kernel, 'call'));
    }
}
