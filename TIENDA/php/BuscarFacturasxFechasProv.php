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
       header('Content-Type: text/html; charset=UTF-8');
       include("Conexion.php");
       $_usuario=$_SESSION['user'];
       $xFechaInicio = $_POST['fechaInicio'];
       $xFechaFin    = $_POST['fechaFin'];

          $strSQl="SELECT  Fecha,FactSri, IdMov , SubTotal , Descuento, Impuesto, IFNULL(Total,0) as Total FROM movta ".
                    " WHERE Fecha >=? AND Fecha <=? ORDER BY IdMov, Fecha ";
          $stmt = $conexion->prepare($strSQl);
          $stmt->bind_param("ss", $xFechaInicio, $xFechaFin);
          $stmt->execute();
          $rs = $stmt->get_result();
          while ($reg= mysqli_fetch_assoc($rs) )
          {
            $arreglo['Fecha'][]= $reg['Fecha'];
            $arreglo['FactSri'][]= $reg['FactSri'];
            $arreglo['IdMov'][]= $reg['IdMov'];
            $arreglo['SubTotal'][]= $reg['SubTotal'];
            $arreglo['Descuento'][]= $reg['Descuento'];
            $arreglo['Impuesto'][]= $reg['Impuesto'];
            $arreglo['Total'][]= $reg['Total'];
          }
          echo json_encode($arreglo);

      }

