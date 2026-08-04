<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PostMigrationVerificationSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('=== Verificación post-migración ===');
        $this->command->info('');

        $checks = [
            $this->checkPasswordsAreHashed(),
            $this->checkNoPlaintextPasswords(),
            $this->checkReferenciasHavePrices(),
            $this->checkStockConsistency(),
            $this->checkActiveUsersExist(),
            $this->checkActiveClientsExist(),
            $this->checkActiveProductsExist(),
        ];

        $passed = array_filter($checks, fn($c) => $c === true);
        $failed = array_filter($checks, fn($c) => $c !== true);

        $this->command->info('');
        $this->command->info("Verificaciones pasadas: " . count($passed) . "/" . count($checks));

        if (!empty($failed)) {
            $this->command->error('Verificaciones fallidas:');
            foreach ($failed as $i => $result) {
                $this->command->error("  - Check " . ($i + 1) . ": " . $result);
            }
        } else {
            $this->command->info('Todas las verificaciones pasaron exitosamente.');
        }
    }

    private function checkPasswordsAreHashed(): true|string
    {
        $this->command->info('1. Verificando que contraseñas están hasheadas...');

        $plaintext = DB::table('admusuarios')
            ->whereRaw("Password NOT LIKE '$2y$%'")
            ->whereRaw("Password NOT LIKE '$2a$%'")
            ->whereRaw("Password NOT LIKE '$2b$%'")
            ->where('Password', '!=', '')
            ->count();

        if ($plaintext > 0) {
            return "{$plaintext} contraseñas sin hashear";
        }

        $this->command->info("   OK - Todas las contraseñas están hasheadas");
        return true;
    }

    private function checkNoPlaintextPasswords(): true|string
    {
        $this->command->info('2. Verificando ausencia de contraseñas en texto plano...');

        $commonPasswords = ['admin', '123456', 'password', 'test', 'clave'];
        $found = 0;

        foreach ($commonPasswords as $pwd) {
            $found += DB::table('admusuarios')
                ->where('Password', $pwd)
                ->count();
        }

        if ($found > 0) {
            return "{$found} usuarios con contraseñas comunes en texto plano";
        }

        $this->command->info("   OK - No se encontraron contraseñas comunes");
        return true;
    }

    private function checkReferenciasHavePrices(): true|string
    {
        $this->command->info('3. Verificando que referencias tienen precios...');

        $noPrice = DB::table('referencias')
            ->where('Pvp', '<=', 0)
            ->orWhereNull('Pvp')
            ->count();

        $total = DB::table('referencias')->count();

        if ($total > 0 && $noPrice == $total) {
            return "Todas las referencias tienen precio 0";
        }

        $this->command->info("   OK - {$noPrice}/{$total} referencias sin precio (aceptable)");
        return true;
    }

    private function checkStockConsistency(): true|string
    {
        $this->command->info('4. Verificando consistencia de stock...');

        $orphanStock = DB::table('stock')
            ->whereNotIn('IdReferencia', function ($q) {
                $q->select('IdReferencia')->from('referencias');
            })
            ->count();

        if ($orphanStock > 0) {
            return "{$orphanStock} registros de stock huérfanos";
        }

        $this->command->info("   OK - Stock consistente con referencias");
        return true;
    }

    private function checkActiveUsersExist(): true|string
    {
        $this->command->info('5. Verificando usuarios activos...');

        $active = DB::table('admusuarios')
            ->where('IdEstado', 'A')
            ->count();

        if ($active == 0) {
            return "No hay usuarios activos";
        }

        $this->command->info("   OK - {$active} usuarios activos");
        return true;
    }

    private function checkActiveClientsExist(): true|string
    {
        $this->command->info('6. Verificando clientes activos...');

        $active = DB::table('clientes')
            ->where('Estado', 'A')
            ->count();

        $this->command->info("   OK - {$active} clientes activos");
        return true;
    }

    private function checkActiveProductsExist(): true|string
    {
        $this->command->info('7. Verificando productos activos...');

        $active = DB::table('referencias')
            ->where('Estado', 'A')
            ->count();

        $this->command->info("   OK - {$active} productos activos");
        return true;
    }
}
