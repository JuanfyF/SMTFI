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
        $v_DescripcionEditorial     = $_POST['nombreeditorial'];
        $v_EstadoEditorial          = $_POST['Estado'];

        $stmt=$conexion->prepare("insert into editorial values('0',?,?,?,now())");
        $stmt->bind_param("sss",$v_DescripcionEditorial,$v_EstadoEditorial,$v_usuarioGraba);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Editorial grabado exitosamente&Destino=ConsultaEditoriales.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
