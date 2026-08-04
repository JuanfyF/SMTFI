<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       header('Content-Type: text/html; charset=UTF-8');
       include("Conexion.php");
       $_usuario=$_SESSION['user'];
       $x_idAlmacen   = $_POST['IdAlmacen'];
       $x_IdTipDoc    = $_POST['IdTipoDoc'];
       $x_Secuencial  = $_POST['Secuencial'];

       $strsql="UPDATE srisecuencial SET SecuencialSRI=? ".
               " WHERE IdTipoDocumento= ?".
               "   AND IdAlmacen =? ";
       $stmt = $conexion->prepare($strsql);
       $stmt->bind_param("iii", $x_Secuencial, $x_IdTipDoc, $x_idAlmacen);

            if ($stmt->execute())
            {
               echo 'Secuencial de Documento actualizado exitosamente';
            }
            else
            {
                echo "Error: ".$strsql."<br>".$conexion->error;
            }



      }

