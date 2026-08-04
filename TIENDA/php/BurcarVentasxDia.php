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
       $v_criterio= $_POST['criterio'];
       $v_buscarPor= $_POST['BuscarPor'];
       if($v_buscarPor=='N')
       {
         $strSQl="SELECT a.IdReferencia as Refe,a.Isbn as Isbn, a.DescripcionReferencia as Descripcion, IFNULL(b.stock,0) as saldo,
                         IFNULL(a.Pvp ,0) as pvp, IFNULL(a.AnioEdicion ,0) as Anio, a.CodigoBarra as Barra
                    FROM referencias a , stock b
                   WHERE a.DescripcionReferencia like ? and a.IdReferencia = b.IdReferencia ";
          $stmt = $conexion->prepare($strSQl);
          $criterioBusqueda = "%".$v_criterio."%";
          $stmt->bind_param("s", $criterioBusqueda);
       }
      if($v_buscarPor=='C')
      {
         $strSQl="SELECT a.IdReferencia as Refe,a.Isbn as Isbn, a.DescripcionReferencia as Descripcion, IFNULL(b.stock,0) as saldo,
                         IFNULL(a.Pvp ,0) as pvp, IFNULL(a.AnioEdicion ,0) as Anio, a.CodigoBarra as Barra
                    FROM referencias a , stock b
                   WHERE a.Isbn like ? and a.IdReferencia = b.IdReferencia  ";
         $stmt = $conexion->prepare($strSQl);
         $criterioBusqueda = "%".$v_criterio."%";
         $stmt->bind_param("s", $criterioBusqueda);
       }

       $stmt->execute();
       $rs = $stmt->get_result();
       while ($reg= mysqli_fetch_assoc($rs) )
       {

          $arreglo['data'][]= $reg;
       }

          echo json_encode($arreglo);

      }

