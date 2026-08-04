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
        $IdUsuario           =   $_REQUEST['IdUsuario'];

        $stmt = $conexion->prepare("UPDATE admusuarios SET EstadoUsuario = 'X', aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdUsuario = ?");
        $stmt->bind_param("si", $v_usuarioGraba, $IdUsuario);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Usuario eliminado exitosamente&Destino=ConsultaUsuarios.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

