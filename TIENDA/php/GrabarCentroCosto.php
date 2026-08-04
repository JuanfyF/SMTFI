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
        $v_CodigoCentroCosto        = $_POST['CodigoCentroCosto'];
        $v_DescripcionCentroCosto   = $_POST['DescripcionCentroCosto'];
        $v_EstadoCentroCosto        = $_POST['EstadoCentroCosto'];

        $stmt=$conexion->prepare("insert into admcentrocosto values('0',?,?,?)");
        $stmt->bind_param("sss",$v_CodigoCentroCosto,$v_DescripcionCentroCosto,$v_EstadoCentroCosto);


            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Centro Costo grabado exitosamente&Destino=ConsultaCentroCosto.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
