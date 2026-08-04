<?php
/**
 * Script de migración de contraseñas a bcrypt.
 * 
 * Ejecutar UNA VEZ para hashear todas las contraseñas en texto plano
 * que existen en la tabla admusuarios.
 * 
 * Uso: php migrate_passwords.php
 */

require_once __DIR__ . '/Conexion.php';

echo "=== Migración de contraseñas a bcrypt ===\n\n";

$stmt = $conexion->prepare("SELECT IdUsuario, UserName, Password FROM admusuarios");
$stmt->execute();
$result = $stmt->get_result();

$migradas = 0;
$ya_hasheadas = 0;
$errores = 0;

while ($row = $result->fetch_assoc()) {
    $password = $row['Password'];
    $username = $row['UserName'];
    $id = $row['IdUsuario'];
    
    // Verificar si ya está hasheada (bcrypt produces 60-char strings starting with $2y$)
    if (strlen($password) >= 60 && substr($password, 0, 4) === '$2y$') {
        echo "[OK] '$username' - Ya tiene hash bcrypt\n";
        $ya_hasheadas++;
        continue;
    }
    
    // Hashear la contraseña en texto plano
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    
    if ($hashed === false) {
        echo "[ERROR] '$username' - No se pudo hashear la contraseña\n";
        $errores++;
        continue;
    }
    
    $update = $conexion->prepare("UPDATE admusuarios SET Password = ? WHERE IdUsuario = ?");
    $update->bind_param("si", $hashed, $id);
    
    if ($update->execute()) {
        echo "[MIGRADO] '$username' - Contraseña hasheada con bcrypt\n";
        $migradas++;
    } else {
        echo "[ERROR] '$username' - Error al actualizar: " . $conexion->error . "\n";
        $errores++;
    }
    $update->close();
}

$stmt->close();
$conexion->close();

echo "\n=== Resumen ===\n";
echo "Migradas: $migradas\n";
echo "Ya hasheadas: $ya_hasheadas\n";
echo "Errores: $errores\n";
echo "\nIMPORTANTE: Verificar que el login funciona correctamente después de la migración.\n";
