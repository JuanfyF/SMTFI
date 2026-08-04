<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        require_once __DIR__ . '/csrf.php';
        verify_csrf();
        include("Conexion.php");

        $x_IdCentroCosto = $_REQUEST['IdCentroCosto'];

        $stmt = $conexion->prepare("UPDATE admcentrocosto SET EstadoCentroCosto = 'X' WHERE IdCentroCosto = ?");
        $stmt->bind_param("i", $x_IdCentroCosto);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Centro Costo Eliminado exitosamente&Destino=ConsultaCentroCosto.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

