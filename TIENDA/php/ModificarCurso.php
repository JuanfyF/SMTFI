<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {

       include("Conexion.php");
       $v_IdCurso=$_REQUEST['IdCurso'];
       $stmt=$conexion->prepare("Select * from cursos  where IdCurso=?");
       $stmt->bind_param("i",$v_IdCurso);
       $stmt->execute();
       $rs=$stmt->get_result();
       $reg=mysqli_fetch_assoc($rs);
       $v_IdFormacion=$reg['IdFormacion'];
       $v_IdNivel =$reg['IdNivel'];
       $v_IdPeriodoLectivo =$reg['IdPeriodoLectivo'];
       $v_IdParalelo =$reg['IdParalelo'];
       $v_capacidad=$reg['Capacidad'];
       $v_disponibles=$reg['Disponibles'];
       $v_IdJornada=$reg['IdJornada'];
       $v_EstadoCurso=$reg['EstadoCursos'];


       $stmt=$conexion->prepare("Select * from niveles where idNivel =?");
       $stmt->bind_param("i",$v_IdNivel);
       $stmt->execute();
       $rsNiveles=$stmt->get_result();
       $regNiveles=mysqli_fetch_assoc($rsNiveles);
       $v_IdNivel =$regNiveles['idNivel'];
       $v_Nombre=$regNiveles['NivelDescripcion'];
       $lisNiveles="<option value='".htmlspecialchars($v_IdNivel)."' Selected>".htmlspecialchars($v_Nombre)."</option>";



       // Paralelos
       $ListaParalelos='';
       $stmt=$conexion->prepare("Select * from paralelos where IdParalelo!=?");
       $stmt->bind_param("s",$v_IdParalelo);
       $stmt->execute();
       $ResultParalelos=$stmt->get_result();
       while($reg_Paralelos=  mysqli_fetch_array($ResultParalelos))
       {
           $CodigoParalelo=$reg_Paralelos['idParalelo'];
           $NombreParalelo=$reg_Paralelos['DescParalelo'];
           $ListaParalelos.=
              "<option value='".htmlspecialchars($CodigoParalelo)."'>".htmlspecialchars($NombreParalelo)."</option>";
       }
       $stmt=$conexion->prepare("Select * from paralelos where IdParalelo=?");
       $stmt->bind_param("s",$v_IdParalelo);
       $stmt->execute();
       $ResultParalelos=$stmt->get_result();
       while($reg_Paralelos=  mysqli_fetch_array($ResultParalelos))
       {
           $CodigoParalelo=$reg_Paralelos['idParalelo'];
           $NombreParalelo=$reg_Paralelos['DescParalelo'];
           $ListaParalelos.=
              "<option value='".htmlspecialchars($CodigoParalelo)."' selected>".htmlspecialchars($NombreParalelo)."</option>";
       }
       // Formacion
       $ListaFormacion='';
       $stmt=$conexion->prepare("Select * from formaciones where IdFormacion!=?");
       $stmt->bind_param("i",$v_IdFormacion);
       $stmt->execute();
       $ResultFormacion=$stmt->get_result();
       while($reg_Formacion=  mysqli_fetch_array($ResultFormacion))
       {
           $IdFormacion=$reg_Formacion['IdFormacion'];
           $NombreFormacion=$reg_Formacion['DescripcionFormacion'];
           $ListaFormacion.=
              "<option value='".htmlspecialchars($IdFormacion)."'>".htmlspecialchars($NombreFormacion)."</option>";
       }
       $stmt=$conexion->prepare("Select * from formaciones where IdFormacion=?");
       $stmt->bind_param("i",$v_IdFormacion);
       $stmt->execute();
       $ResultFormacion=$stmt->get_result();
       while($reg_Formacion=  mysqli_fetch_array($ResultFormacion))
       {
           $IdFormacion=$reg_Formacion['IdFormacion'];
           $NombreFormacion=$reg_Formacion['DescripcionFormacion'];
           $ListaFormacion.=
              "<option value='".htmlspecialchars($IdFormacion)."' selected>".htmlspecialchars($NombreFormacion)."</option>";
       }
       //Periodos Lectivos
       $ListaPeriodosLectivos='';
       $stmt=$conexion->prepare("Select * from periodoslectivo where IdPeriodoLectivo=?");
       $stmt->bind_param("i",$v_IdPeriodoLectivo);
       $stmt->execute();
       $ResultPeriodosLectivos=$stmt->get_result();
       while($reg_PeriodosLectivos=  mysqli_fetch_array($ResultPeriodosLectivos))
       {
           $TipoPeriodosLectivos=$reg_PeriodosLectivos['IdPeriodoLectivo'];
           $NombrePeriodosLectivos=$reg_PeriodosLectivos['AnioInicial'].'-'.$reg_PeriodosLectivos['AnioFinal'];
           $ListaPeriodosLectivos=$ListaPeriodosLectivos.
              "<option value='".htmlspecialchars($TipoPeriodosLectivos)."' selected>".htmlspecialchars($NombrePeriodosLectivos)."</option>";
       }
       $stmt=$conexion->prepare("Select * from periodoslectivo where IdPeriodoLectivo!=?");
       $stmt->bind_param("i",$v_IdPeriodoLectivo);
       $stmt->execute();
       $ResultPeriodosLectivos=$stmt->get_result();
       while($reg_PeriodosLectivos=  mysqli_fetch_array($ResultPeriodosLectivos))
       {
           $TipoPeriodosLectivos=$reg_PeriodosLectivos['IdPeriodoLectivo'];
           $NombrePeriodosLectivos=$reg_PeriodosLectivos['AnioInicial'].'-'.$reg_PeriodosLectivos['AnioFinal'];
           $ListaPeriodosLectivos=$ListaPeriodosLectivos.
              "<option value='".htmlspecialchars($TipoPeriodosLectivos)."' >".htmlspecialchars($NombrePeriodosLectivos)."</option>";
       }
       // Estados

       $ListaEstado='';
       $v_descEstado='';
       if($v_EstadoCurso=='A') {
          $v_descEstado="Activo";
       }
       if($v_EstadoCurso=='I') {
          $v_descEstado="Inactivo";
       }

       $ListaEstado.= "<option value='".htmlspecialchars($v_EstadoCurso)."' Selected>".htmlspecialchars($v_descEstado)."</option>";
       $ListaEstado.= "<option value='A' >Activo</option>";
       $ListaEstado.= "<option value='I' >Inactivo</option>";
    }

  ?>

<head>
<title> SISTEMA ACADEMICO </title>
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

    <form id='formulario'  role='form' method='POST' enctype='multipart/form-data' action='ActualizarCurso.php'>
       <section   style="color:#0080FF; background-color: #FFBF00; font-family:Verdana ;" />
            <h2 align=left>&nbspMODIFICAR CURSO
               <?php echo "<button class='btn btn-primary btn-lg' title='Regresar' style='font-size:20px;color:#0080FF;background-color: #FFBF00;border:none' onClick='window.location=\"../inicio/menu.php\"' type='button'> <span class='glyphicon glyphicon-backward'></span> </button>";?>
               <?php
               echo "<button id='btn_grabar' class='btn btn-primary btn-lg' title='Grabar' onclick='' type='submit' style='font-size:20px;color:#0080FF;background-color: #FFBF00;border:none'><span class='glyphicon glyphicon-floppy-save'></span></button>";
               ?>
            </h2>
      </section>

         <div class="form-row">
            <div class="form-group col-md-12">
             <label style='color:#0080FF' for="f_IdNivel">&nbsp&nbspId Curso:&nbsp&nbsp</label>
             <center><input style='color:#0080FF' id='IdCurso' name='IdCurso' class='form-control input-sm' readonly=""
             value = '<?php echo htmlspecialchars($v_IdCurso);?>' >
            </div>


         <div class='form-row'>
            <div class="form-group col-md-12">
             <label style='color:#0080FF'for="f_periodolectivo">Periodo Lectivo:</label>
              <select id='IdPeriodoLectivo' name='IdPeriodoLectivo' class='form-control input-sm' required' >
                 <?php echo $ListaPeriodosLectivos;?>
              </select>
           </div>
         </div>

         <div class='form-row'>
            <div class="form-group col-md-12">
             <label style='color:#0080FF'for="f_niveles">Niveles:</label>
              <select id='IdNivel' name='IdNivel' class='form-control input-sm' required' disabled="yes" >
                 <?php echo $lisNiveles;?>
              </select>
           </div>
         </div>

         <div class='form-row'>
            <div class="form-group col-md-12">
             <label style='color:#0080FF'for="f_niveles">Formación:</label>
              <select id='IdFormacion' name='IdFormacion' class='form-control input-sm' required' >
               <option value=''>Seleccionar</option>"
                 <?php echo $ListaFormacion;?>
              </select>
           </div>
         </div>
         <div class='form-row'>
            <div class="form-group col-md-12">
             <label style='color:#0080FF'for="f_paralelos">Paralelos:</label>
              <select id='IdParalelo' name='IdParalelo' class='form-control input-sm' required' >
                 <?php echo $ListaParalelos;?>
              </select>
           </div>
         </div>

         <div class='form-row'>
            <div class="form-group col-md-12">
             <label style='color:#0080FF'for="f_paralelos">Estado:</label>
              <select id='Estado' name='Estado' class='form-control input-sm' required' >
                <?php echo $ListaEstado;?>
              </select>
           </div>
         </div>

    </form>
 </section>
<p style='font-size:16pt;color:red' id='mi_mensaje' name='mi_mensaje'>  </p>
</body>
</html>
