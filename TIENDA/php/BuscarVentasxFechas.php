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

          $strSQl="SELECT Fecha, SUM(SubTotal) as Subtotal, IFNULL(SUM(Descuento),0) as Descuento, SUM(Impuesto) as Impuesto, IFNULL(SUM(Total),0) as Total FROM movta WHERE Fecha >=? AND Fecha <=? GROUP BY Fecha";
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

