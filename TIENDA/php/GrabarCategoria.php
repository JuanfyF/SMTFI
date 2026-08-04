<?php

    session_start();
    require_once __DIR__ . '/csrf.php';
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        verify_csrf();
        include("Conexion.php");
        $v_usuarioGraba             = $_SESSION['user'];
        $v_DescripcionCategoria     = $_POST['nombrecategoria'];
        $v_EstadoCategoria          = $_POST['estadocategoria'];

        $stmt=$conexion->prepare("insert into categorias values('0',?,?,?,now())");
        $stmt->bind_param("sss",$v_DescripcionCategoria,$v_EstadoCategoria,$v_usuarioGraba);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Categoria grabado exitosamente&Destino=ConsultaCategorias.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
