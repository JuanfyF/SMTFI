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

        $strSQl="SELECT DescripcionColegio, SUM(cantidad) as Cantidad,  SUM(SubTotal) AS Subtotal, SUM(movta.Descuento) AS Descuento, SUM(Impuesto) AS Impuesto,
                  IFNULL(SUM(Total),0) AS Total FROM movta, movref, colegios
                    WHERE Fecha >=? AND Fecha <=?
                  AND movta.idmov = movref.idmov
                  AND movta.idempresa = colegios.idcolegio
                  GROUP BY 1 ";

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

