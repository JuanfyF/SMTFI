<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        include("Conexion.php");

       $IdAutor    = $_POST['IdAutor'];
       $DescAutor  = $_POST['nombreautor'];
       $Estado         = $_POST['EstadoAutor'];
       $v_usuarioGraba = $_SESSION['user'];

        $stmt=$conexion->prepare("update autores set DescripcionAutor=?,EstadoAutor=?,aud_usuario_proc=?,aud_fecha_proc=now() where IdAutor=?");
        $stmt->bind_param("sssi",$DescAutor,$Estado,$v_usuarioGraba,$IdAutor);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Autor actualizado exitosamente&Destino=ConsultaAutores.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
