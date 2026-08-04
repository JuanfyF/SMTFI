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
        $v_usuarioGraba          = $_SESSION['user'];
        $v_NombreAlmacen         = $_POST['NombreAlmacen'];
        $v_IdPunto               = $_POST['IdPunto'];
        $v_Direccion             = $_POST['Direccion'];
         $v_Telefonos            = $_POST['Telefonos'];
         $v_estado               = $_POST['Estado'];

        $stmt=$conexion->prepare("insert into almacenes values('0',?,?,?,?,?,?,now())");
        $stmt->bind_param("ssssss",$v_NombreAlmacen,$v_IdPunto,$v_Direccion,$v_Telefonos,$v_estado,$v_usuarioGraba);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Autor grabado exitosamente&Destino=ConsultaAlmacenes.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
