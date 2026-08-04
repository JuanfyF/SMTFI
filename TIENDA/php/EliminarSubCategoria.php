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
       $IdSubCategoria   = $_REQUEST['IdSubCategoria'];

       $v_usuarioGraba         =   $_SESSION['user'];

        $stmt = $conexion->prepare("UPDATE subcategorias SET EstadoSubCategoria = 'X', aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdSubCategoria = ?");
        $stmt->bind_param("si", $v_usuarioGraba, $IdSubCategoria);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=SubCategoria eliminado exitosamente&Destino=ConsultaSubCategorias.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

