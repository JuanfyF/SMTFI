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
       $IdProveedor   = $_REQUEST['IdProveedor'];

       $v_usuarioGraba         =   $_SESSION['user'];

        $stmt = $conexion->prepare("UPDATE proveedores SET EstadoProveedor = 'X', aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdProveedor = ?");
        $stmt->bind_param("si", $v_usuarioGraba, $IdProveedor);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Proveedor eliminado exitosamente&Destino=ConsultaProveedores.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

