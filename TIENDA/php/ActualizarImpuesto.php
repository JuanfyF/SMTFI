<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        require_once __DIR__ . '/csrf.php';
        verify_csrf();
        include("Conexion.php");

        $v_usuarioGraba         = $_SESSION['user'];
        $v_IdImpuesto            = $_POST['IdImpuesto'];
        $v_CodigoSRI            = $_POST['CodigoSRI'];
        $v_porcentaje             = $_POST['porcentaje'];
        $v_Estado          = $_POST['Estado'];
        $v_DescripcionImpuesto          = $_POST['Descripcion'];

        $stmt = $conexion->prepare("UPDATE porcentajesRetenciones SET Descripcion = ?, CodigoSRI = ?, ValorPorcentaje = ?, Estado = ? WHERE IdPorcentaje = ?");
        $stmt->bind_param("sssii", $v_DescripcionImpuesto, $v_CodigoSRI, $v_porcentaje, $v_Estado, $v_IdImpuesto);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Impuesto actualizado exitosamente&Destino=ConsultaImpuestos.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
