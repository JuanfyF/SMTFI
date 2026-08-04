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

       $IdBanco    = $_REQUEST['IdBanco'];

        $stmt = $conexion->prepare("UPDATE bancos SET EstadoBanco = 'X' WHERE IdBanco = ?");
        $stmt->bind_param("i", $IdBanco);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Banco eliminado exitosamente&Destino=ConsultaBancos.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

