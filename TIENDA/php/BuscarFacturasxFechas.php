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

          $strSQl="SELECT  DescripcionAlmacen,TipDoc,DescripcionTipoDocumento,movta.aud_fecha_proc aud_fecha_proc,FactSri, IdMov , SubTotal , Descuento, Impuesto, Total as Total FROM movta, tipodocumento,almacenes ".
                    " WHERE movta.TipDoc = tipodocumento.IdTipoDocumento  and movta.Fecha >=? AND movta.Fecha <=? ".
                    "   AND movta.IdAlmacen = almacenes.IdAlmacen Order By movta.Fecha ";
          $stmt = $conexion->prepare($strSQl);
          $stmt->bind_param("ss", $xFechaInicio, $xFechaFin);
          $stmt->execute();
          $rs = $stmt->get_result();
          while ($reg= mysqli_fetch_assoc($rs) )
          {
            $arreglo['DescripcionAlmacen'][]= $reg['DescripcionAlmacen'];
            $arreglo['TipDoc'][]= $reg['TipDoc'];
            $arreglo['DescripcionTipoDocumento'][]= $reg['DescripcionTipoDocumento'];
            $arreglo['Fecha'][]= $reg['aud_fecha_proc'];
            $arreglo['FactSri'][]= $reg['FactSri'];
            $arreglo['IdMov'][]= $reg['IdMov'];
            $arreglo['SubTotal'][]= $reg['SubTotal'];
            $arreglo['Descuento'][]= $reg['Descuento'];
            $arreglo['Impuesto'][]= $reg['Impuesto'];
            $arreglo['Total'][]= $reg['Total'];
          }
          echo json_encode($arreglo);

      }

