<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        include("Conexion.php");

       $IdCategoria    = $_POST['IdCategoria'];
       $DescCategoria  = $_POST['nombrecategoria'];
       $Estado         = $_POST['estadocategoria'];
       $v_usuarioGraba = $_SESSION['user'];

        $stmt=$conexion->prepare("update categorias set DescripcionCategoria=?,EstadoCategoria=?,aud_usuario_proc=?,aud_fecha_proc=now() where IdCategoria=?");
        $stmt->bind_param("sssi",$DescCategoria,$Estado,$v_usuarioGraba,$IdCategoria);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Categoria actualizado exitosamente&Destino=ConsultaCategorias.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
