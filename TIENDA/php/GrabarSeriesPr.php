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
       // include('generaXML.php');
        #---- Datos del sistema --------------------------#
        $xUsuario         = $_SESSION['user'];
        $xIdAlmacen       = $_SESSION['idalmacen'];
        $xSeries          = $_POST['NumerosSerie'];
        $xCodigoItem      = $_POST['CodigoItem'];
        $xCantFilas       = $_POST['Cantidad'];
        $xIdCaja          = 1;
        $i                = 0;
        $flagError        = '';
        $msgError ='';
        echo $xCantFilas;

        for($i=0;$i<$xCantFilas;$i++)
        {
          echo $i;
          $sqlInsertSN="INSERT INTO tmp_numeros_serie_co VALUES(?, ?, ?, ?, ?)";
          $stmtSN=$conexion->prepare($sqlInsertSN);
          $stmtSN->bind_param("iisss", $xIdAlmacen, $xIdCaja, $xUsuario, $xCodigoItem, $xSeries[$i]);

                if($stmtSN->execute()==TRUE)
                    {
                    }
                else
                    {
                      $flagError=1;
                      $msgError.= "Error al grabar numeros de serie: .<br> ".$sqlInsertSN.'--'.$stmtSN->error;
                    }
                $stmtSN->close();
        }

        if($flagError==1)
        {
           $conexion->rollback();
        }
        echo $msgError;
    }


