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
        $v_CodigoSRI            = $_POST['CodigoSRI'];
        $v_porcentaje             = $_POST['porcentaje'];
        $v_Estado          = $_POST['Estado'];
        $v_DescripcionImpuesto          = $_POST['Descripcion'];

        $SqlInsert="insert into porcentajesRetenciones (idPorcentaje,ValorPorcentaje,CodigoSRI,Descripcion,Estado) values(0, ?, ?, ?, ?)";
        $stmt=$conexion->prepare($SqlInsert);
        $stmt->bind_param("dsss", $v_porcentaje, $v_CodigoSRI, $v_DescripcionImpuesto, $v_Estado);

            if ($stmt->execute()==TRUE)
            {
               header('Location:Mensajes.php?mensaje=Impuesto grabado exitosamente&Destino=ConsultaImpuestos.php' );
            }
            else
            {
                echo "Error: ".$SqlInsert."<br>".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }
