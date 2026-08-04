<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {

       include("Conexion.php");
       $x_usuario = $_SESSION['user'];

       $x_IdCaja  = $_REQUEST['IdCaja'];
       $stmt=$conexion->prepare("select * from cajas where IdCaja=?");
       $stmt->bind_param("i",$x_IdCaja);
       $stmt->execute();
       $rsCaja=$stmt->get_result();
       $regCaja=mysqli_fetch_assoc($rsCaja);
       $xIdAlmacen = $regCaja['IdAlmacen'];
       $xDescCaja = $regCaja['DescripcionCaja'];
       $xEstado = $regCaja['EstadoCaja'];




       $ListaAlmacenes='';
       $stmt=$conexion->prepare("SELECT * FROM almacenes where IdAlmacen = ?");
       $stmt->bind_param("i",$xIdAlmacen);
       $stmt->execute();
       $rsAlmacenes=$stmt->get_result();
       $regAlmacenes = mysqli_fetch_assoc($rsAlmacenes);
       $DescAlmacen = $regAlmacenes['DescripcionAlmacen'];
       $ListaAlmacenes.="<option value='".htmlspecialchars($xEstado)."' Selected>".htmlspecialchars($DescAlmacen)."</option>";

       $stmt=$conexion->prepare("SELECT * FROM where IdAlmacen != ?");
       $stmt->bind_param("i",$xIdAlmacen);
       $stmt->execute();
       $rsAlmacenes=$stmt->get_result();
       while($regAlmacenes=  mysqli_fetch_array($rsAlmacenes))
       {
           $IdAlmacen=$regAlmacenes['IdAlmacen'];
           $DescripcionAlmacen=$regAlmacenes['DescripcionAlmacen'];
           $ListaAlmacenes.=
              "<option value='".htmlspecialchars($IdAlmacen)."'>".htmlspecialchars($DescripcionAlmacen)."</option>";
       }

       $ListaEstados='';
       $stmt=$conexion->prepare("SELECT * FROM admestados where IdEstado = ?");
       $stmt->bind_param("s",$xEstado);
       $stmt->execute();
       $rsestados=$stmt->get_result();
       $regEstados = mysqli_fetch_assoc($rsestados);
       $DescEstado = $regEstados['DescripcionEstado'];
       $ListaEstados.="<option value='".htmlspecialchars($xEstado)."' Selected>".htmlspecialchars($DescEstado)."</option>";
       $stmt=$conexion->prepare("SELECT * FROM admestados where IdEstado != ?");
       $stmt->bind_param("s",$xEstado);
       $stmt->execute();
       $rsestados=$stmt->get_result();
       while($regEstados=  mysqli_fetch_array($rsestados))
       {
           $IdEstado=$regEstados['IdEstado'];
           $DescripcionEstado=$regEstados['DescripcionEstado'];
           $ListaEstados.=
              "<option value='".htmlspecialchars($IdEstado)."'>".htmlspecialchars($DescripcionEstado)."</option>";
       }

     }
 ?>

<!DOCTYPE html>
<html>
<head>
  <?php include('head.php'); ?>

</head>
<!---   <body onload='return inicio(\"\")'>    -->
<body>
<section>
  <form id='formulario' name='formulario'  role='form' method='POST' enctype='multipart/form-data' action='ActualizarCaja.php'>
      <div class='container'>
        <div class='panel panel-default'>
            <?php echo"<div class='panel-heading' style='font-size: 20px;color:#0080FF;font-weight:bold;'>Modificar Caja
              <button class='btn btn-primary btn-sm' title='Regresar' style='font-size:16px;color:#0080FF;background-color:    #FFBF00;border:none' onClick='window.location=\"ConsultaCajas.php\"' type='button'> <span class='glyphicon glyphicon-backward'></span></button>";?>
            <?php echo"<button class='btn btn-primary btn-sm' title='Grabar' style='font-size:16px;color:#0080FF;background-color:    #FFBF00;border:none' type='submit'> <span class='glyphicon glyphicon-floppy-disk'></span> </button>";?>
              <button class='btn btn-primary btn-sm' title='Limpiar' style='font-size:16px;color:#0080FF;background-color:#FFBF00;border:none' type='button'><span class='glyphicon glyphicon-refresh'></span> </button>
            </div>
          <div class="panel-body">
              <div class="panel-body" style="width:75%; float:left; display:block;">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="f_usuario">Id Caja:</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="IdCaja" name="IdCaja" readonly="yes" value="<?php echo htmlspecialchars($x_IdCaja);?>"  >
                  </div>

                 <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="estado">Almacenes:</label>
                      <select style='color:#0080FF' id='IdAlmacen' name='IdAlmacen' class='form-control' required='yes' >
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaAlmacenes;
                         ?>
                      </select>
                 </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="f_usuario">Descripción Caja:</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="DescripcionCaja" name="DescripcionCaja" placeholder="Descripción Caja" value='<?php echo htmlspecialchars($xDescCaja);?>'>
                  </div>
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="estado">Estado:</label>
                      <select style='color:#0080FF' id='EstadoCaja' name='EstadoCaja' class='form-control' required' >
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaEstados;
                         ?>
                      </select>
                  </div>
                </div>
              </div>
          </div>
        </div>

 </form>
</section>

<p style='font-size:16pt;color:red' id='mi_mensaje' name='mi_mensaje'>  </p>
</body>
</html>

