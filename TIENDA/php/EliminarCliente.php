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
       $xIdCliente     =   $_REQUEST['IdCliente'];
       $xUsuario       =   $_SESSION["user"];

        $stmt = $conexion->prepare("UPDATE clientes SET Estado = 'X', aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdCliente = ?");
        $stmt->bind_param("si", $xUsuario, $xIdCliente);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Cliente eliminado exitosamente&Destino=ConsultaClientes.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

