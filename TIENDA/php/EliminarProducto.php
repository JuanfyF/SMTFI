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
        $v_usuarioGraba         =   $_SESSION['user'];
        $IdReferencia           =   $_POST['IdProducto'];

        $stmt = $conexion->prepare("UPDATE referencias SET IdReferencia = 'X', aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdReferencia = ?");
        $stmt->bind_param("si", $v_usuarioGraba, $IdReferencia);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Producto eliminado exitosamente&Destino=ConsultaReferencias.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

