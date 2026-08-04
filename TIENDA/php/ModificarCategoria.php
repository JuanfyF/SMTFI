<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {

       include("Conexion.php");

       $x_usuario    = $_SESSION['user'];
       $x_IdCategoria = $_REQUEST['IdCategoria'];

       $stmt=$conexion->prepare("select * from categorias where IdCategoria= ?");
       $stmt->bind_param("i",$x_IdCategoria);
       $stmt->execute();
       $rs=$stmt->get_result();
       $reg=mysqli_fetch_assoc($rs);

       $DescCategoria = $reg['DescripcionCategoria'];
       $xEstado = $reg['EstadoCategoria'];


       ##### ---------- Estados -----------#############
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
  <form id='formulario' name='formulario'  role='form' method='POST' enctype='multipart/form-data' action='ActualizarCategoria.php'>
      <div class='container'>
        <div class='panel panel-default'>
            <?php echo"<div class='panel-heading' style='font-size: 20px;color:#0080FF;font-weight:bold;'>Modificar Categoría
              <button class='btn btn-primary btn-sm' title='Regresar' style='font-size:16px;color:#0080FF;background-color:    #FFBF00;border:none' onClick='window.location=\"ConsultaCategorias.php\"' type='button'> <span class='glyphicon glyphicon-backward'></span></button>";?>
            <?php echo"<button class='btn btn-primary btn-sm' title='Grabar' style='font-size:16px;color:#0080FF;background-color:    #FFBF00;border:none' type='submit'> <span class='glyphicon glyphicon-floppy-disk'></span> </button>";?>
              <button class='btn btn-primary btn-sm' title='Limpiar' style='font-size:16px;color:#0080FF;background-color:#FFBF00;border:none' type='button'><span class='glyphicon glyphicon-refresh'></span> </button>
            </div>
          <div class="panel-body">
              <div class="panel-body" style="width:75%; float:left; display:block;">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <input type='hidden' id='IdCategoria' name='IdCategoria' value='<?php echo htmlspecialchars($x_IdCategoria);  ?>'>
                    <label style='color:#0080FF' for="f_usuario">Descripción Categoría:</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="nombrecategoria" name="nombrecategoria" placeholder="Nombre Categoría" value='<?php echo htmlspecialchars($DescCategoria);  ?>' onblur='return VerificarDatos()'>
                  </div>
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="estado">Estado:</label>
                      <select style='color:#0080FF' id='estadocategoria' name='estadocategoria' class='form-control' required' >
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

