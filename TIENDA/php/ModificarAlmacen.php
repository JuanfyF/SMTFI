<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {

       include("Conexion.php");
       $xIdAlmacen     =   $_REQUEST['IdAlmacen'];
       $stmt=$conexion->prepare("select * from almacenes where IdAlmacen=?");
       $stmt->bind_param("i",$xIdAlmacen);
       $stmt->execute();
       $rs=$stmt->get_result();
       $reg=mysqli_fetch_assoc($rs);
       $xDescripcionAlmacen = $reg['DescripcionAlmacen'];
       $xTelefonos = $reg['TelefonosAlmacen'];
       $xIdPunto    =$reg['IdPunto'];
       $xDireccion = $reg['DireccionAlmacen'];
       $xEstado  = $reg['EstadoAlmacen'];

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


<head>
			<title> SISTEMA IMPORTBOOKS</title>
			<script type='text/javascript' src='../js/funciones.js'> 					</script>
			<script type='text/javascript' src='../js/alertifyjs/alertify.js'> 	</script>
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
  <form id='formulario' name='formulario'  role='form' method='POST' enctype='multipart/form-data' action='ActualizarAlmacen.php'>
      <div class='container'>
        <div class='panel panel-default'>
            <?php echo"<div class='panel-heading' style='font-size: 20px;color:#0080FF;font-weight:bold;'>Modificar Almacen
              <button class='btn btn-primary btn-sm' title='Regresar' style='font-size:16px;color:#0080FF;background-color:    #FFBF00;border:none' onClick='window.location=\"ConsultaAlmacenes.php\"' type='button'> <span class='glyphicon glyphicon-backward'></span></button>";?>
            <?php echo"<button class='btn btn-primary btn-sm' title='Grabar' style='font-size:16px;color:#0080FF;background-color:    #FFBF00;border:none' type='submit'> <span class='glyphicon glyphicon-floppy-disk'></span> </button>";?>
              <button class='btn btn-primary btn-sm' title='Limpiar' style='font-size:16px;color:#0080FF;background-color:#FFBF00;border:none' type='button'><span class='glyphicon glyphicon-refresh'></span> </button>
            </div>
          <div class="panel-body">
              <div class="panel-body" style="width:75%; float:left; display:block;">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <input type='hidden' id='IdAlmacen' name='IdAlmacen' value='<?php echo htmlspecialchars($xIdAlmacen);  ?>'>
                    <label style='color:#0080FF' for="f_usuario">Descripción Almacen:</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="NombreAlmacen" name="NombreAlmacen" placeholder="Descripción del ALmacen" value='<?php echo htmlspecialchars($xDescripcionAlmacen);?>'>
                  </div>
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="f_usuario">Id Punto:</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="IdPunto" name="IdPunto" placeholder="Identificación del punto" value='<?php echo htmlspecialchars($xIdPunto);?>'>
                  </div>
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="estado">Dirección Establecimiento:</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="Direccion" name="Direccion" placeholder="Dirección del Alamcen" value='<?php echo htmlspecialchars($xDireccion);?>'>
                  </div>
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="estado">Teléfonos:</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="Telefonos" name="Telefonos" placeholder="Teléfonos" value='<?php echo htmlspecialchars($xTelefonos);?>'>
                  </div>
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF' for="estado">&nbsp&nbspEstado:</label>
                      <select style='color:#0080FF' id='Estado' name='Estado' class='form-control' required' >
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

