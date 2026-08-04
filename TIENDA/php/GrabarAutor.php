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
        $v_usuarioGraba         = $_SESSION['user'];
        $v_NombreAutor          = $_POST['nombreautor'];
        $v_EstadoAutor          = $_POST['EstadoAutor'];

        $stmt=$conexion->prepare("insert into autores values('0',?,?,?,now())");
        $stmt->bind_param("sss",$v_NombreAutor,$v_EstadoAutor,$v_usuarioGraba);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Autor grabado exitosamente&Destino=ConsultaAutores.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
