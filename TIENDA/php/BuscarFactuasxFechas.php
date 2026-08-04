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

          $strSQl="SELECT  TipDoc,DescripcionTipoDocumento Desc,Fecha, IdMov , FactSri,SubTotal , Descuento, Impuesto, ".
                        " Total FROM movta ,tipodocumento ".
                    " WHERE movta.TipDoc =tipodocumento.IdTipoDocumento ".
                    " and movta.Fecha >=? AND movta.Fecha <=? ORDER BY movta.Fecha ";

          $stmt = $conexion->prepare($strSQl);
          $stmt->bind_param("ss", $xFechaInicio, $xFechaFin);
          $stmt->execute();
          $rs = $stmt->get_result();
          while ($reg= mysqli_fetch_assoc($rs) )
          {

            $arreglo['data'][]= $reg;
           }

          echo json_encode($arreglo);

      }

