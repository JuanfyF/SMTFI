<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       include("Conexion.php");
       $html ='';
       $xIdMov     =   $_REQUEST['IdMov'];
       $xUsuario   =   $_SESSION["user"];

       $stmt = $conexion->prepare("Select * from movta where IdMov=?");
       $stmt->bind_param("i", $xIdMov);
       $stmt->execute();
       $rs = $stmt->get_result();
       $regMovta= mysqli_fetch_assoc($rs);
       $xIdCliente = $regMovta['IdCliente'];
       $xIdCaja =  $regMovta['IdCaja'];
       $xFecha =  $regMovta['Fecha'];
       $xSubTotalCab= $regMovta['SubTotal'];
       $xDescuentoCab= $regMovta['Descuento'];
       $xImpuestoCab= $regMovta['Impuesto'];
       $xTotalCab= $regMovta['Total'];
       $xIdAsginacion= $regMovta['IdAsignacion'];
       $xIdAlmacen= $regMovta['IdAlmacen'];
       $xIdEmpresa= $regMovta['IdEmpresa'];
       $xSri= $regMovta['FactSri'];
       $xUsuario= $regMovta['aud_usuario_proc'];

       $stmt2 = $conexion->prepare("Select * from colegios where IdColegio=?");
       $stmt2->bind_param("i", $xIdEmpresa);
       $stmt2->execute();
       $rs1 = $stmt2->get_result();
       $regColegio= mysqli_fetch_assoc($rs1);
       $xNombreColegio = $regColegio['DescripcionColegio'];

       $stmt3 = $conexion->prepare("Select * from clientes where IdCliente=?");
       $stmt3->bind_param("i", $xIdCliente);
       $stmt3->execute();
       $rs2 = $stmt3->get_result();
       $regCliente= mysqli_fetch_assoc($rs2);
       $xNombreCliente = $regCliente['Apellidos'].' '.$regCliente['Nombres'];

       $stmt4 = $conexion->prepare("Select * from movref where IdMov=?");
       $stmt4->bind_param("i", $xIdMov);
       $stmt4->execute();
       $rs3 = $stmt4->get_result();
       while($regDetalle= mysqli_fetch_array($rs3))
       {
          $xItem = $regDetalle['IdReferencia'];
          $xPrecio =   $regDetalle['Precio'];
          $xCantidad = $regDetalle['Cantidad'];
          $xSubTotal = $regDetalle['TotalBruto'];
          $xDescuento = $regDetalle['Descuento'];
          $xImpuesto = $regDetalle['ValorImpto'];
          $xTotal = $regDetalle['TotalLinea'];
            $stmt5 = $conexion->prepare("Select * from referencias where IdReferencia=?");
            $stmt5->bind_param("i", $xItem);
            $stmt5->execute();
            $rs4 = $stmt5->get_result();
            $regProductos= mysqli_fetch_assoc($rs4);
            $xNombreItem = $regProductos['DescripcionReferencia'];
            $html.="<tr><td>".htmlspecialchars($xItem)."</td><td>".htmlspecialchars($xNombreItem)."</td><td>".htmlspecialchars($xPrecio)."</td><td>".htmlspecialchars($xCantidad)."</td><td>".htmlspecialchars($xSubTotal)."</td><td>".htmlspecialchars($xDescuento)."</td><td>".htmlspecialchars($xImpuesto)."</td><td>".htmlspecialchars($xTotal)."</td></tr>";
            $stmt5->close();
       }
       $stmt->close();
       $stmt2->close();
       $stmt3->close();
       $stmt4->close();
      }
?>


<!DOCTYPE html>
<html>
<head>
      <title> SISTEMA IMPORTBOOKS</title>
      <script type='text/javascript' src='../js/funciones.js'>          </script>
      <script type='text/javascript' src='../js/alertifyjs/alertify.js'>  </script>
      <script type='text/javascript' language='javascript' src='../js/jquery.js'> </script>
      <meta http-equiv='Content-Type' content='text/html'; charset='utf-8'/>
      <meta name='viewport' content='width=device-width, initial-scale=1, maximum-scale=1'/>
      <link rel='stylesheet' href='../css/estilos.css' >
      <link rel='stylesheet' href='../css/bootstrap.min.css'>
      <link rel='stylesheet' href='../js/alertifyjs/css/alertify.css' />

</head>
<!---   <body onload='return inicio(\"\")'>    -->
<body>
<section>
  <form id='formulario' name='formulario'  role='form' method='POST' enctype='multipart/form-data' action='#'>
      <div class='container'>
          <div class='panel panel-default'>
            <?php echo "<div class='panel-heading' style='font-size: 12px;color:#0080FF;font-weight:bold;'>CONSULTA DE FACTURA [DETALLE] ";?>
          </div>
          <div class="panel-body">
              <div class="panel-body" style="width:100%; float:left; display:block;">
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px' for="IdProducto">No. Mov</label>
                    <input style='color:#0080FF;font-size: 12px' type="text" class="form-control" id="IdProducto" name="IdProducto" readonly="yes" value='<?php echo htmlspecialchars($xIdMov);?>' >
                  </div>
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px' for="codigoBarra">Fecha:</label>
                    <input style='color:#0080FF;font-size: 12px' type="text" name='codigoBarra' class="form-control" id="codigoBarra"  value='<?php echo htmlspecialchars($xFecha);?>' readonly="yes">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px'  for="f_apellidos">Sec. SRI: </label>
                    <input style='color:#0080FF;font-size: 12px' type="text" onkeypress="return pulsar(event)" class="form-control" id="nombreProducto" name='nombreProducto' value='<?php echo htmlspecialchars($xSri);?>' readonly="yes">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px'  for="f_ISBN">Cliente: </label>
                    <input style='color:#0080FF;font-size: 12px' type="text" class="form-control" id="isbn" name='isbn' readonly="yes" value='<?php echo htmlspecialchars($xNombreCliente);?>' >
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px' for="estado">Colegio:</label>
                    <input style='color:#0080FF;font-size: 12px' type="text" class="form-control" id="isbn" name='isbn' readonly="yes" value='<?php echo htmlspecialchars($xNombreColegio);?>' >
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px' for="estado">SubTotal:</label>
                    <input style='color:#0080FF;font-size: 12px' type="text" class="form-control" id="isbn" name='isbn' readonly="yes" value='<?php echo htmlspecialchars($xSubTotalCab);?>' >
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px' for="estado">Descuento:</label>
                    <input style='color:#0080FF;font-size: 12px' type="text" class="form-control" id="isbn" name='isbn' readonly="yes" value='<?php echo htmlspecialchars($xDescuentoCab);?>' >
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px' for="estado">Impuesto:</label>
                    <input style='color:#0080FF;font-size: 12px' type="text" class="form-control" id="isbn" name='isbn' readonly="yes" value='<?php echo htmlspecialchars($xImpuestoCab);?>' >
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF;font-size: 12px' for="estado">Total:</label>
                    <input style='color:#0080FF;font-size: 12px' type="text" class="form-control" id="isbn" name='isbn' readonly="yes" value='<?php echo htmlspecialchars($xTotalCab);?>' >
                  </div>
                </div>
              </div>
              <div class="form-group col-md-12">
                    <table class='table table-bordered table-hover' style='font-size: 12px' >
                      <thead class='fixedHeader' >
                          <tr >
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Id Producto</center></b></th>
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Descripción</center></b></th>
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Precio</center></b></th>
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Cantidad</center></b></th>
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Subtotal</center></b></th>
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Descuento</center></b></th>
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Impuesto</center></b></th>
                              <th  bgcolor='#FFFF00' style='color: #0080FF;font-size: 12px'><b><center>Total</center></b></th>
                          </tr>
                       </thead>
                          <?php echo $html;?>
                    </table>
              </div>
          </div>
        </div>
      </div>
   </form>
</section>

<p style='font-size:16pt;color:red' id='mi_mensaje' name='mi_mensaje'>  </p>
</body>
</html>
