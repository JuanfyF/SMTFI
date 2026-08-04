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
        $v_IdAlmacen            = $_POST['IdAlmacen'];
        $v_DescCaja             = $_POST['DescripcionCaja'];
        $v_EstadoCaja          = $_POST['EstadoCaja'];

        $stmt=$conexion->prepare("insert into cajas values(?,'0',?,?)");
        $stmt->bind_param("iss",$v_IdAlmacen,$v_DescCaja,$v_EstadoCaja);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Caja grabado exitosamente&Destino=ConsultaCajas.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
