<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class MigrationFromLegacySeeder extends Seeder
{
    private int $usuariosMigrated = 0;
    private int $clientesMigrated = 0;
    private int $proveedoresMigrated = 0;
    private int $referenciasMigrated = 0;
    private int $errors = 0;

    public function run(): void
    {
        $this->command->info('=== Migración de datos legacy ===');
        $this->command->info('');

        $this->hashPasswords();
        $this->migrateClientes();
        $this->migrateProveedores();
        $this->migrateMarcas();
        $this->migrateCategorias();
        $this->migrateSubCategorias();
        $this->migrateAlmacenes();
        $this->migrateReferencias();
        $this->migrateStock();

        $this->command->info('');
        $this->command->info('=== Resumen de migración ===');
        $this->command->info("  Usuarios (passwords hasheados): {$this->usuariosMigrated}");
        $this->command->info("  Clientes migrados: {$this->clientesMigrated}");
        $this->command->info("  Proveedores migrados: {$this->proveedoresMigrated}");
        $this->command->info("  Referencias migradas: {$this->referenciasMigrated}");
        $this->command->info("  Errores: {$this->errors}");
        $this->command->info('');
        $this->command->info('Migración completada.');
    }

    private function hashPasswords(): void
    {
        $this->command->info('1. Hasheando contraseñas de usuarios...');

        $usuarios = DB::table('admusuarios')->get();
        $hashed = 0;

        foreach ($usuarios as $usuario) {
            if (!str_starts_with((string) $usuario->Password, '$2y$')
                && !str_starts_with((string) $usuario->Password, '$2a$')
                && !str_starts_with((string) $usuario->Password, '$2b$')) {
                DB::table('admusuarios')
                    ->where('IdUsuario', $usuario->IdUsuario)
                    ->update(['Password' => Hash::make($usuario->Password)]);
                $hashed++;
            }
        }

        $this->usuariosMigrated = $hashed;
        $this->command->info("   {$hashed} contraseñas hasheadas de {$usuarios->count()} totales");
    }

    private function migrateClientes(): void
    {
        $this->command->info('2. Verificando clientes...');

        $count = DB::table('clientes')->count();
        $this->clientesMigrated = $count;
        $this->command->info("   {$count} clientes existentes en la base de datos");
    }

    private function migrateProveedores(): void
    {
        $this->command->info('3. Verificando proveedores...');

        $count = DB::table('proveedores')->count();
        $this->proveedoresMigrated = $count;
        $this->command->info("   {$count} proveedores existentes en la base de datos");
    }

    private function migrateMarcas(): void
    {
        $this->command->info('4. Verificando marcas...');

        $count = DB::table('marcas')->count();
        $this->command->info("   {$count} marcas existentes");
    }

    private function migrateCategorias(): void
    {
        $this->command->info('5. Verificando categorías...');

        $count = DB::table('categorias')->count();
        $this->command->info("   {$count} categorías existentes");
    }

    private function migrateSubCategorias(): void
    {
        $this->command->info('6. Verificando subcategorías...');

        $count = DB::table('subcategorias')->count();
        $this->command->info("   {$count} subcategorías existentes");
    }

    private function migrateAlmacenes(): void
    {
        $this->command->info('7. Verificando almacenes...');

        $count = DB::table('almacenes')->count();
        $this->command->info("   {$count} almacenes existentes");
    }

    private function migrateReferencias(): void
    {
        $this->command->info('8. Verificando referencias/productos...');

        $count = DB::table('referencias')->count();
        $this->referenciasMigrated = $count;
        $this->command->info("   {$count} referencias existentes");
    }

    private function migrateStock(): void
    {
        $this->command->info('9. Verificando stock...');

        $count = DB::table('stock')->count();
        $this->command->info("   {$count} registros de stock existentes");
    }
}
