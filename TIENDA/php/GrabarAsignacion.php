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
        $xIdCaja                = $_POST['IdCaja'];
        $xIdCajero              = $_POST['IdCajero'];
        $xIdTurno               = $_POST['IdTurno'];
        $xFechaAsignacion       = $_POST['FechaAsignacion'];
        $xBase                  = $_POST['base'];
        $xIdAlmacen             = 1;
        $xEstado                = "A";
        $stmt=$conexion->prepare("insert into controlcaja values('0',?,?,?,?,?,?,?,now(),?)");
        $stmt->bind_param("iiiisdsi",$xIdCaja,$xIdTurno,$xIdCajero,$xIdAlmacen,$xFechaAsignacion,$xBase,$xEstado,$v_usuarioGraba);


            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Asignacion grabado exitosamente&Destino=ConsultaAsignacion.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
