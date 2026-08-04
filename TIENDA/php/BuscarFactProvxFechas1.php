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

          $strSQl="SELECT   DescripcionAlmacen,Fecha,RUC,DescripcionProveedor,IdFacturaProveedor,IdFacturaProveedorSRI,".
                         "  Subtotal,Descuento,Iva,Total,DescripcionEstadoFinanciero ".
                    " FROM  factprov,proveedores,estadofinancierofacturaproveedor,almacenes".
                    " WHERE Fecha >=? AND Fecha <=? ".
                    "   AND factprov.IdAlmacen = almacenes.IdAlmacen  ".
                    "   AND factprov.IdProveedor = proveedores.IdProveedor".
                    "   AND estadofinancierofacturaproveedor.IdEstadoFinanciero= factprov.EstadoFinancieroFactura";
         $stmt = $conexion->prepare($strSQl);
         $stmt->bind_param("ss", $xFechaInicio, $xFechaFin);
         $stmt->execute();
         $rs = $stmt->get_result();
          while ($reg= mysqli_fetch_array($rs) )
          {
            $arreglo['DescripcionAlmacen'][]= $reg['DescripcionAlmacen'];
            $arreglo['Fecha'][]= $reg['Fecha'];
            $arreglo['RUC'][]= $reg['RUC'];
            $arreglo['DescripcionProveedor'][]= $reg['DescripcionProveedor'];
            $arreglo['IdFacturaProveedor'][]= $reg['IdFacturaProveedor'];
            $arreglo['IdFacturaProveedorSRI'][]= $reg['IdFacturaProveedorSRI'];
            $arreglo['Subtotal'][]= $reg['Subtotal'];
            $arreglo['Descuento'][]= $reg['Descuento'];
            $arreglo['Iva'][]= $reg['Iva'];
            $arreglo['Total'][]= $reg['Total'];
            $arreglo['DescripcionEstadoFinanciero'][]= $reg['DescripcionEstadoFinanciero'];
          }
          echo json_encode($arreglo);

      }


