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
        $strsql="select * from SriSecuencial where IdTipoDocumento=3";
        $rs=  mysqli_query($conexion, $strsql);
        $regSecSri  =  mysqli_fetch_assoc($rs);
        $x_SecSri=$regSecSri['SecuencialSRI'];

        $x_usuarioGraba         = $_SESSION['user'];
        $x_IdFacProveedor= $_POST['NumeroFactProveedor'];
        $x_NumeroCompletoFactura=$_POST['sri'];
        $x_SubTotal= $_POST['SubTotal'];
        $x_Iva=$_POST['iva'];
        $x_Total=$_POST['total'];
        $x_IdPorcentajeRetenido=$_POST['IdPorcentaje'];
        $x_ValorRetenido=$_POST['valorRetenido'];
        $x_Fecha=$_POST['fechaRetencion'];
        $conexion->autocommit(FALSE);
        $stmt = $conexion->prepare("INSERT INTO Retenciones VALUES(0, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'A', DATE_SUB(NOW(), INTERVAL 5 HOUR), ?)");
        $stmt->bind_param("isiidddids", $x_IdFacProveedor, $x_NumeroCompletoFactura, $x_SecSri, $x_SubTotal, $x_Iva, $x_Total, $x_IdPorcentajeRetenido, $x_ValorRetenido, $x_Fecha, $x_usuarioGraba);

            if ($stmt->execute())
            {
                $last_id=$conexion->insert_id;

                $stmt2 = $conexion->prepare("UPDATE SriSecuencial SET SecuencialSRI = ?+1, IdMovInterno = ? WHERE IdTipoDocumento = 3");
                $stmt2->bind_param("ii", $x_SecSri, $last_id);
                if($stmt2->execute())
                {
                    $msgError='';
                }
                else
                {
                    $msgError.= "Error al actualizar secuencial SRI: .<br>".$conexion->error;
                }
                $stmt2->close();
                if ($msgError=='')
                {
                   header('Location:Mensajes.php?mensaje=Retención grabada exitosamente&Destino=ConsultaRetenciones.php' );
                   $conexion->commit();
                   //generaXML_fe($IdMov);
                }
                else
                {
                   $conexion->rollback();
                }
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
