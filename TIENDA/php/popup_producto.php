<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {

       include("Conexion.php");

       $xIdReferencia     =   $_REQUEST['IdReferencia'];
       $xUsuario          =   $_SESSION["user"];

       $stmt = $conexion->prepare("Select * from referencias where IdReferencia=?");
       $stmt->bind_param("i", $xIdReferencia);
       $stmt->execute();
       $rs = $stmt->get_result();
       $reg= mysqli_fetch_assoc($rs);
       $xCodigoBarra            = $reg['CodigoBarra'];
       $xDescripcionReferencia  = $reg['DescripcionReferencia'];
       $xIdMarca                = $reg['IdMarca'];
       $xIdEditorial            = $reg['IdEditorial'];
       $xAnioEdicion            = $reg['AnioEdicion'];
       $xIdAutor                = $reg['IdAutor'];
       $xIdCategoria            = $reg['IdCategoria'];
       $xIdSubCategoria         = $reg['IdSubCategoria'];
       $xIdProveedor            = $reg['IdProveedor'];
       $xIsbn                   = $reg['Isbn'];
       $xCosto1                 = $reg['Costo1'];
       $xCostoPromedio          = $reg['CostoPromedio'];
       $xUltimoCosto            = $reg['UltimoCosto'];
       $xDescuento              = $reg['Descuento'];
       $xPvp                    = $reg['Pvp'];
       $xCargaIva               = $reg['CargaIva'];
       $xIdUbicacion            = $reg['IdUbicacion'];
       $xStock                  = $reg['Stock'];
       $xEstado                 = $reg['Estado'];
       $stmt->close();
       if($xUltimoCosto==null)
       {
        $xUltimoCosto=0;
       }

       if($xCosto1==null)
       {
          $xCosto1=0;
       }
       if($xCosto2==null)
       {
          $xCosto2=0;
       }
       if($xUltimoCostoCosto==null)
       {
          $xUltimoCostoCosto=0;
       }
       if($xIdUbicacion==null)
       {
          $xIdUbicacion=0;
       }
       if($xAnioEdicion==null)
       {
          $xAnioEdicion=0;
       }
       if($xCostoPromedio==null)
       {
         $xCostoPromedio=0;
       }
       ### ----- Editorial ------ ####
/*       $ListaEditorial='';
       $SqlEditorial="Select * from editorial where IdEditorial=$xIdEditorial
                         and EstadoEditorial='A'";
       $ResultEditorial=  mysqli_query($conexion, $SqlEditorial);
       $reg_Editorial  =  mysqli_fetch_assoc($ResultEditorial);
       $IdEditorial    =  $reg_Editorial['IdEditorial'];
       $DescEditorial  =  $reg_Editorial['DescripcionEditorial'];
       $ListaEditorial.= "<option value='".$IdEditorial."' Selected>".$DescEditorial."</option>";
       $SqlEditorial="Select * from editorial where IdEditorial !=$xIdEditorial
                         and EstadoEditorial='A'";
       $ResultEditorial=  mysqli_query($conexion, $SqlEditorial);
       while($reg_Editorial=  mysqli_fetch_array($ResultEditorial))
       {
           $IdEditorial=$reg_Editorial['IdEditorial'];
           $DescEditorial=$reg_Editorial['DescripcionEditorial'];
           $ListaEditorial.=
              "<option value='".$IdEditorial."'>".$DescEditorial."</option>";
       }      */

       ### ----- Marcas ------ ####
       $ListaMarca='';
       if($xIdMarca ==null)
       {
          $xIdMarca=0;
       }
       $stmtMarca = $conexion->prepare("Select * from marcas where IdMarca = ? and EstadoMarca='A'");
       $stmtMarca->bind_param("i", $xIdMarca);
       $stmtMarca->execute();
       $ResultMarca=  $stmtMarca->get_result();
       $reg_Marca  =  mysqli_fetch_assoc($ResultMarca);
       $IdMarca    =  $reg_Marca['IdMarca'];
       $DescMarca  =  $reg_Marca['DescripcionMarca'];
       if($IdMarca!=0)
       {
        $ListaMarca.= "<option value='".$IdMarca."' Selected>".htmlspecialchars($DescMarca)."</option>";
       }
       $stmtMarca->close();
       $stmtMarca2 = $conexion->prepare("Select * from marcas where IdMarca != ? and EstadoMarca='A'");
       $stmtMarca2->bind_param("i", $xIdMarca);
       $stmtMarca2->execute();
       $ResultMarca=  $stmtMarca2->get_result();
       while($reg_Marca=  mysqli_fetch_array($ResultMarca))
       {
           $IdMarca=$reg_Marca['IdMarca'];
           $DescMarca=$reg_Marca['DescripcionMarca'];
           $ListaMarca.=
              "<option value='".$IdMarca."'>".htmlspecialchars($DescMarca)."</option>";
       }
       $stmtMarca2->close();
       ### ----- Autores ------ ####
/*       $ListaAutores='';
       If($xIdAutor ==null)
       {
          $xIdAutor=0;
       }
       $SqlAutores="Select * from autores where IdAutor = $xIdAutor
                         and EstadoAutor='A'";
       $ResultAutores=  mysqli_query($conexion, $SqlAutores);
       $reg_Autores  =  mysqli_fetch_assoc($ResultAutores);
       $IdAutor    =  $reg_Autores['IdAutor'];
       $DescAutor  =  $reg_Autores['DescripcionAutor'];
       $ListaAutores.= "<option value='".$IdAutor."' Selected>".$DescAutor."</option>";
       $SqlAutores="Select * from autores where IdAutor !=$xIdAutor
                         and EstadoAutor='A'";
       $ResultAutores=  mysqli_query($conexion, $SqlAutores);
       while($reg_Autores=  mysqli_fetch_array($ResultAutores))
       {
           $IdAutor=$reg_Autores['IdAutor'];
           $DescAutores=$reg_Autores['DescripcionAutor'];
           $ListaAutores.=
              "<option value='".$IdAutor."'>".$DescAutor."</option>";
       }     */
       ### ----- Categorias ------ ####
       $ListaCategorias='';
       if($xIdCategoria ==null)
       {
          $xIdCategoria=0;
       }
       $stmtCategoria = $conexion->prepare("Select * from categorias where IdCategoria = ? and EstadoCategoria='A'");
       $stmtCategoria->bind_param("i", $xIdCategoria);
       $stmtCategoria->execute();
       $ResultCategorias=  $stmtCategoria->get_result();
       $reg_Categorias  =  mysqli_fetch_assoc($ResultCategorias);
       $IdCategoria    =  $reg_Categorias['IdCategoria'];
       $DescCategoria  =  $reg_Categorias['DescripcionCategoria'];
       $ListaCategorias.= "<option value='".$IdCategoria."' Selected>".htmlspecialchars($DescCategoria)."</option>";
       $stmtCategoria->close();
       $stmtCategoria2 = $conexion->prepare("Select * from categorias where IdCategoria != ? and EstadoCategoria='A'");
       $stmtCategoria2->bind_param("i", $xIdCategoria);
       $stmtCategoria2->execute();
       $ResultCategorias=  $stmtCategoria2->get_result();
       while($reg_Categorias=  mysqli_fetch_array($ResultCategorias))
       {
           $IdCategoria=$reg_Categorias['IdCategoria'];
           $DescCategoria=$reg_Categorias['DescripcionCategoria'];
           $ListaCategorias.=
              "<option value='".$IdCategoria."'>".htmlspecialchars($DescCategoria)."</option>";
       }
       $stmtCategoria2->close();

       ### ----- SubCategorias ------ ####
       $ListaSubCategorias='';
       if($xIdSubCategoria ==null)
       {
          $xIdSubCategoria=0;
       }
       $stmtSubCategoria = $conexion->prepare("Select * from subcategorias where IdSubCategoria = ? and EstadoSubCategoria='A'");
       $stmtSubCategoria->bind_param("i", $xIdSubCategoria);
       $stmtSubCategoria->execute();
       $ResultSubCategorias=  $stmtSubCategoria->get_result();
       $reg_SubCategorias  =  mysqli_fetch_assoc($ResultSubCategorias);
       $IdSubCategoria    =  $reg_SubCategorias['IdSubCategoria'];
       $DescSubCategoria  =  $reg_SubCategorias['DescripcionSubCategoria'];
       $ListaSubCategoria.= "<option value='".$IdSubCategoria."' Selected>".htmlspecialchars($DescSubCategoria)."</option>";
       $stmtSubCategoria->close();
       $stmtSubCategoria2 = $conexion->prepare("Select * from subcategorias where IdSubCategoria != ? and EstadoSubCategoria='A'");
       $stmtSubCategoria2->bind_param("i", $xIdSubCategoria);
       $stmtSubCategoria2->execute();
       $ResultSubCategorias=  $stmtSubCategoria2->get_result();
       while($reg_SubCategorias=  mysqli_fetch_array($ResultSubCategorias))
       {
           $IdSubCategoria=$reg_SubCategorias['IdSubCategoria'];
           $DescSubCategoria=$reg_SubCategorias['DescripcionSubCategoria'];
           $ListaSubCategoria.=
              "<option value='".$IdSubCategoria."'>".htmlspecialchars($DescSubCategoria)."</option>";
       }
       $stmtSubCategoria2->close();
       ###------   Proveedores------------####
       $ListaProveedores='';
       if($xIdProveedor ==null)
       {
          $xIdProveedor=0;
       }
       $stmtProveedor = $conexion->prepare("Select * from proveedores where IdProveedor=? and EstadoProveedor='A'");
       $stmtProveedor->bind_param("i", $xIdProveedor);
       $stmtProveedor->execute();
       $ResultProveedores=  $stmtProveedor->get_result();
       $reg_Proveedores = mysqli_fetch_assoc($ResultProveedores);
       $IdProveedor = $reg_Proveedores['IdProveedor'];
       $DescProveedor = $reg_Proveedores['DescripcionProveedor'];
       if($IdProveedor!=0)
        {
            $ListaProveedores.="<option value='".$IdProveedor."' Selected>".htmlspecialchars($DescProveedor)."</option>";
       }
       $stmtProveedor->close();
       $stmtProveedor2 = $conexion->prepare("Select * from proveedores where IdProveedor != ? and EstadoProveedor='A'");
       $stmtProveedor2->bind_param("i", $xIdProveedor);
       $stmtProveedor2->execute();
       $ResultProveedores=  $stmtProveedor2->get_result();
       while($reg_Proveedores=  mysqli_fetch_array($ResultProveedores))
       {
           $IdProveedor=$reg_Proveedores['IdProveedor'];
           $DescProveedor=$reg_Proveedores['DescripcionProveedor'];
           $ListaProveedores.=
              "<option value='".$IdProveedor."'>".htmlspecialchars($DescProveedor)."</option>";
       }
       $stmtProveedor2->close();
      ###------   Ubicacion------------####

       $ListaUbicacion='';
       if($xIdUbicacion ==null)
       {
          $xIdUbicacion=0;
       }
       $stmtUbicacion = $conexion->prepare("Select * from ubicacion where IdPercha= ? and EstadoUbicacion='A'");
       $stmtUbicacion->bind_param("i", $xIdUbicacion);
       $stmtUbicacion->execute();
       $ResultUbicacion=  $stmtUbicacion->get_result();
       $reg_Ubicacion = mysqli_fetch_assoc($ResultUbicacion);
       $IdUbicacion=$reg_Ubicacion['IdPercha'];
       if($xIdUbicacion !=0)
       {
         $DescUbicacion='Columna '.$reg_Ubicacion['Columna'].' Fila '.$reg_Ubicacion['Fila'] ;
         $ListaUbicacion.="<option value='".$IdUbicacion."' Selected>".htmlspecialchars($DescUbicacion)."</option>";
       }

       $stmtUbicacion->close();
       $stmtUbicacion2 = $conexion->prepare("Select * from ubicacion where IdPercha != ? and EstadoUbicacion='A'");
       $stmtUbicacion2->bind_param("i", $xIdUbicacion);
       $stmtUbicacion2->execute();
       $ResultUbicacion=  $stmtUbicacion2->get_result();
       while($reg_Ubicacion=  mysqli_fetch_array($ResultUbicacion))
       {
           $IdUbicacion=$reg_Ubicacion['IdPercha'];
           $DescUbicacion='Columna '.$reg_Ubicacion['Columna'].' Fila '.$reg_Ubicacion['Fila'] ;
           $ListaUbicacion.=
              "<option value='".$IdUbicacion."'>".htmlspecialchars($DescUbicacion)."</option>";
       }
       $stmtUbicacion2->close();
       ##### ---------- Estados -----------#############
       $ListaEstados='';
       $stmtEstado = $conexion->prepare("SELECT * FROM admestados where IdEstado = ?");
       $stmtEstado->bind_param("s", $xEstado);
       $stmtEstado->execute();
       $rsestados= $stmtEstado->get_result();
       $regEstados = mysqli_fetch_assoc($rsestados);
       $DescEstado = $regEstados['DescripcionEstado'];
       $ListaEstados.="<option value='".htmlspecialchars($xEstado)."' Selected>".htmlspecialchars($DescEstado)."</option>";

       $stmtEstado->close();
       $stmtEstado2 = $conexion->prepare("SELECT * FROM admestados where IdEstado != ?");
       $stmtEstado2->bind_param("s", $xEstado);
       $stmtEstado2->execute();
       $rsestados= $stmtEstado2->get_result();
       while($regEstados=  mysqli_fetch_array($rsestados))
       {
           $IdEstado=$regEstados['IdEstado'];
           $DescripcionEstado=$regEstados['DescripcionEstado'];
           $ListaEstados.=
              "<option value='".$IdEstado."'>".htmlspecialchars($DescripcionEstado)."</option>";
       }
       $stmtEstado2->close();


    }

 ?>


<head>
   <?php include('head.php'); ?>

</head>
<!---   <body onload='return inicio(\"\")'>    -->
<body>
<section>
  <form id='formulario' name='formulario'  role='form' method='POST' enctype='multipart/form-data' action='#'>
      <div class='container'>
        <div class='panel panel-default'>
            <?php echo"<div class='panel-heading' style='font-size: 20px;color:#0080FF;font-weight:bold;'>Consultar Producto
              <button class='btn btn-primary btn-sm' title='Regresar' style='font-size:16px;color:#0080FF;background-color:    #FFBF00;border:none' onClick='window.location=\"ConsultaReferencias.php\"' type='button'> <span class='glyphicon glyphicon-backward'></span></button>";?>

            </div>
          <div class="panel-body">
              <div class="panel-body" style="width:100%; float:left; display:block;">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="IdProducto">Id Producto</label>
                    <input style='color:#0080FF' type="text" class="form-control" id="IdProducto" name="IdProducto" readonly="yes" value='<?php echo htmlspecialchars($xIdReferencia);?>'  onblur='return VerificarDatosUsuario()'>
                  </div>
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF' for="codigoBarra">Code Bar:</label>
                    <input style='color:#0080FF' type="text" name='codigoBarra' class="form-control" id="codigoBarra" placeholder="Ingrese código de Barra" onkeypress="return pulsar(event)" value='<?php echo htmlspecialchars($xCodigoBarra);?>' readonly="yes">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-12">
                    <label style='color:#0080FF'  for="f_apellidos">Descripción Producto: </label>
                    <input style='color:#0080FF' type="text" onkeypress="return pulsar(event)" class="form-control" id="nombreProducto" name='nombreProducto' value='<?php echo htmlspecialchars($xDescripcionReferencia);?>' placeholder="ingrese descripción del Producto" readonly="yes">
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label style='color:#0080FF'  for="f_ISBN">ISBN: </label>
                    <input style='color:#0080FF' type="text" onkeypress="return pulsar(event)" class="form-control" id="isbn" name='isbn' readonly="yes" value='<?php echo htmlspecialchars($xIsbn);?>' placeholder="Ingrese código ISBN del producto">
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_categoria">Categoría:</label>
                    <select style='color:#0080FF' id='IdCategoria' disabled="yes" onkeypress="return pulsar(event)" name='IdCategoria' class="form-control" required>
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaCategorias;
                         ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_subcategoria">SubCategoria:</label>
                    <select style='color:#0080FF' id='IdSubCategoria' disabled="yes" onkeypress="return pulsar(event)" name='IdSubCategoria' class="form-control"  required>
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaSubCategoria;
                         ?>
                    </select>
                  </div>
                </div>
               <div class="form-row">
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_editorial">Marca:</label>
                    <select style='color:#0080FF' id='IdMarca' name='IdMarca' onkeypress="return pulsar(event)" class="form-control"  required disabled="yes">
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaMarca;
                         ?>
                    </select>
                  </div>

                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_editorial">Editorial:</label>
                    <select style='color:#0080FF' id='IdEditorial' name='IdEditorial' onkeypress="return pulsar(event)" class="form-control"  required disabled="yes">
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaEditorial;
                         ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_proveedor">Proveedor:</label>
                    <select style='color:#0080FF' id='IdProveedor' name='IdProveedor' onkeypress="return pulsar(event)" class="form-control" required disabled="yes">
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaProveedores;
                         ?>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_anio">Año Publicación:</label>
                    <input style='color:#0080FF' type="number" step="1" class="form-control" id="anio" onkeypress="return pulsar(event)" name='anio' readonly="yes" placeholder="Año Publicación" value='<?php echo htmlspecialchars($xAnioEdicion);?>'>
                  </div>
                 </div>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_autor">Autor:</label>
                    <select style='color:#0080FF' id='IdAutor' disabled="yes" name='IdAutor' onkeypress="return pulsar(event)" class="form-control" required>
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaAutores;
                         ?>
                    </select>
                  </div>
<!--                    <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_costo1">Costo 1:</label>
                    <input style='color:#0080FF' type="number" step="0.01" class="form-control" onkeypress="return pulsar(event)" id="costo1" name='costo1' readonly="yes" placeholder="Costo 1" value='<?php //echo $xCosto1;?>'>
                  </div> -->
<!--                   <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_costo2">Costo Promedio:</label>
                    <input style='color:#0080FF' type="number" step="0.01" class="form-control" onkeypress="return pulsar(event)" id="costoPromedio" readonly="yes" name='costoPromedio' placeholder="Costo 1" value='<?php //echo $xCostoPromedio;?>'>
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_ultimocosto">Último Costo:</label>
                    <input style='color:#0080FF' type="number" step="0.01" class="form-control" onkeypress="return pulsar(event)" id="ultimoCosto" readonly="yes" name='ultimoCosto' placeholder="Último Costo"value='<?php //echo $xUltimoCosto;?>'>
                  </div> -->
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_descuento">Descuento:</label>
                    <input style='color:#0080FF' type="number" step="0.01" class="form-control" onkeypress="return pulsar(event)" id="descuento" readonly="yes" name='descuento' placeholder="descuento" value='<?php echo htmlspecialchars($xDescuento);?>'>
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_precio">P.V.P.:</label>
                    <input style='color:#0080FF' type="number" step="0.01" class="form-control" onkeypress="return pulsar(event)" id="precio" readonly="yes" name='precio' placeholder="P.V.P." value='<?php echo htmlspecialchars($xPvp);?>'>
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_iva">I.V.A.:</label>
                    <select style='color:#0080FF' disabled="yes" id='IVA' name='IVA' class="form-control" onkeypress="return pulsar(event)" required>
                        <option value='N'>No</option>
                        <option value='S'>Si</option>
                    </select>
                  </div>
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_ubicacion">Ubicación:</label>
                    <select style='color:#0080FF' disabled="yes" id='Ubicacion' name='Ubicacion' onkeypress="return pulsar(event)" class="form-control" >
                        <option value=''>Seleccionar</option>
                        <?php
                           echo $ListaUbicacion;
                         ?>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-3">
                    <label style='color:#0080FF'  for="f_stock">Stock:</label>
                    <input style='color:#0080FF' type="number" step="0.01" class="form-control" onkeypress="return pulsar(event)" id="stock" readonly="yes" name='stock' readonly='yes' placeholder="Stock" value='<?php echo htmlspecialchars($xStock);?>'>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-4">
                    <label style='color:#0080FF' for="estado">&nbsp&nbspEstado:</label>
                      <select style='color:#0080FF' disabled="yes" id='Estado' name='Estado' onkeypress="return pulsar(event)" class='form-control' required' >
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
