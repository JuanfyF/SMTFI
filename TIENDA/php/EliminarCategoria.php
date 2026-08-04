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

       $IdCategoria    = $_REQUEST['IdCategoria'];
       $v_usuarioGraba = $_SESSION['user'];

        $stmt = $conexion->prepare("UPDATE categorias SET EstadoCategoria = 'X', aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdCategoria = ?");
        $stmt->bind_param("si", $v_usuarioGraba, $IdCategoria);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Categoria eliminado exitosamente&Destino=ConsultaCategorias.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

