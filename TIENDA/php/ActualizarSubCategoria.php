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

       $IdSubCategoria    = $_POST['IdSubCategoria'];
       $DescSubCategoria  = $_POST['nombresubcategoria'];
       $Estado         = $_POST['estadosubcategoria'];
       $v_usuarioGraba = $_SESSION['user'];

        $stmt = $conexion->prepare("UPDATE subcategorias SET DescripcionSubCategoria = ?, EstadoSubCategoria = ?, aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdSubCategoria = ?");
        $stmt->bind_param("sssi", $DescSubCategoria, $Estado, $v_usuarioGraba, $IdSubCategoria);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Sub Categoria actualizado exitosamente&Destino=ConsultaSubCategorias.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
