<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        include("Conexion.php");

       $IdCentroCosto    = $_POST['IdCentroCosto'];
       $Codificacion     = $_POST['CodigoCentroCosto'];
       $DescCentroCosto  = $_POST['DescripcionCentroCosto'];
       $Estado         = $_POST['EstadoCentroCosto'];
       $v_usuarioGraba = $_SESSION['user'];

        $stmt=$conexion->prepare("update admcentrocosto set CodificacionCentroCosto=?,DescripcionCentroCosto=?,EstadoCentroCosto=? where IdCentroCosto=?");
        $stmt->bind_param("sssi",$Codificacion,$DescCentroCosto,$Estado,$IdCentroCosto);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Centro Costo actualizado exitosamente&Destino=ConsultaCentroCosto.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
