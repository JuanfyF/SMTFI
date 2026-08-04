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
        $IdMov= $_POST['IdMov'];
        $IdAlmacen = $_SESSION['idalmacen'];
        $html='';
        $sql   ="SELECT r.IdReferencia Refe,r.CodigoBarra CodigoBarra,r.DescripcionReferencia Descripcion,".
                " md.Cantidad Cantidad FROM movimientosinventarios m,movimientosinventariosdetalle md,".
                " referencias r WHERE m.IdMovInventario=md.IdMovInventario AND ".
                " md.IdReferencia = r.IdReferencia AND ".
                " md.IdMovInventario = ? AND ".
                " m.IdAlmacen = ? ";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ii", $IdMov, $IdAlmacen);
        $stmt->execute();
        $rs = $stmt->get_result();

       while ($reg= mysqli_fetch_array($rs) )
         {
            $arreglo['IdReferencia'][]= $reg['Refe'];
            $arreglo['CodigoBarra'][]= $reg['CodigoBarra'];
            $arreglo['Descripcion'][]= utf8_encode($reg['Descripcion']);
            $arreglo['Cantidad'][]= $reg['Cantidad'];

        }
       echo json_encode($arreglo);

  }
