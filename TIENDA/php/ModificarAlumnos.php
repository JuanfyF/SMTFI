<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       include("Conexion.php");
       $v_IdAlumno=$_REQUEST['IdAlumno'];
       $SqlAlumnos="Select * from alumnos where IdAlumno=?";
       $stmtAl=$conexion->prepare($SqlAlumnos);
       $stmtAl->bind_param("i", $v_IdAlumno);
       $stmtAl->execute();
       $ResultSetAlumnos=$stmtAl->get_result();
       $reg_Alumnos=$ResultSetAlumnos->fetch_assoc();
       $stmtAl->close();
       //Datos alumnos para mostrar
            $v_IdAlumno                 = $reg_Alumnos['IdAlumno'];
            $v_Cedula                   = $reg_Alumnos['Cedula'];
            $v_Apellidos                = $reg_Alumnos['Apellidos'];
            $v_Nombres                  = $reg_Alumnos['Nombres'];
            $v_LugarNacimiento          = $reg_Alumnos['LugarNacimiento'];
            $v_FechaNacimiento          = $reg_Alumnos['FechaNacimiento'];
            $v_IdRepresentante          = $reg_Alumnos['IdRepresentante'];
            $v_IdParentesco             = $reg_Alumnos['IdParentesco'];
            $v_Sexo                     = $reg_Alumnos['Sexo'];
            $v_Direccion                = $reg_Alumnos['direccion1'];
            $v_Telefono                 = $reg_Alumnos['TelefonoConvencional1'];
            $v_TelefonoMovil            = $reg_Alumnos['TelefonoMovil'];
            $v_PersonaContacto          = $reg_Alumnos['PersonaContacto'];
            $v_PersonaContactoTelefono  = $reg_Alumnos['PersonaContactoTelefono'];
            $v_Email                    = $reg_Alumnos['Mail'];
            $v_foto                     = $reg_Alumnos['Foto'];
            $v_Etnia                    = $reg_Alumnos['idEtnia'];
            $v_beca                     = $reg_Alumnos['IdBeca'];
            $v_Enfermedad               = $reg_Alumnos['Enfermedades'];
            $v_Estado                   = $reg_Alumnos['Estado'];
      #**************************************
      #  Obtener nombre del representante
      #**************************************
            if($v_IdRepresentante==null){
                $v_nombresRepresentante= '';
                $v_cedulaRepresentante = '';
            }
            else
            {
                $Sql="Select * from representantes where IdRepresentante=?";

                $rs=$conexion->prepare($Sql);
                $rs->bind_param("i", $v_IdRepresentante);
                $rs->execute();
                $reg=  $rs->get_result()->fetch_array();
                $v_nombresRepresentante= $reg['apellidos'].' '.$reg['nombres'];
                $v_cedulaRepresentante = $reg['cedula'];
                $rs->close();
            }

       ###############################################################################
       #Obtener datos de las Etnia                                                   #
       ###############################################################################
       $ListaEtnias='';
       $SqlEtnias="Select * from etnias where IdEtnia=?";
       $stmtEt=$conexion->prepare($SqlEtnias);
       $stmtEt->bind_param("i", $v_Etnia);
       $stmtEt->execute();
       $ResultEtnias=$stmtEt->get_result();
       $reg_Etnias=  $ResultEtnias->fetch_array();
       $Etnia=$reg_Etnias['IdEtnia'];
       $NombreEtnias=$reg_Etnias['EtniaDescripcion'];
       $ListaEtnias.="<option value='".$Etnia."' Selected>".$NombreEtnias."</option>";
       $stmtEt->close();

       $SqlEtnias="Select * from etnias where IdEtnia!=?";
       $stmtEt2=$conexion->prepare($SqlEtnias);
       $stmtEt2->bind_param("i", $v_Etnia);
       $stmtEt2->execute();
       $ResultEtnias=$stmtEt2->get_result();
       while($reg_Etnias=  $ResultEtnias->fetch_array())
       {
           $Etnias=$reg_Etnias['IdEtnia'];
           $NombreEtnias=$reg_Etnias['EtniaDescripcion'];
           $ListaEtnias.= "<option value='".$Etnia."' >".$NombreEtnias."</option>";

       }
       $stmtEt2->close();
       ###############################################################################################
       #Obtener datos Sexo                                                                           #
       ###############################################################################################
       $ListaSexo='';
       $SqlSexo="Select * from sexo where IdSexo=?";
       $stmtSx=$conexion->prepare($SqlSexo);
       $stmtSx->bind_param("s", $v_Sexo);
       $stmtSx->execute();
       $ResultSexo=$stmtSx->get_result();
       $reg_Sexo=  $ResultSexo->fetch_assoc();
       $Sexo=$reg_Sexo['IdSexo'];
       $NombreSexo=$reg_Sexo['SexoDescripcion'];
       $ListaSexo.="<option value='".$Sexo."' Selected>".$NombreSexo."</option>";
       $stmtSx->close();

       $SqlSexo="Select * from sexo where IdSexo!=?";
       $stmtSx2=$conexion->prepare($SqlSexo);
       $stmtSx2->bind_param("s", $v_Sexo);
       $stmtSx2->execute();
       $ResultSexo=$stmtSx2->get_result();
       while($reg_Sexo=  $ResultSexo->fetch_array())
       {
           $Sexo=$reg_Sexo['IdSexo'];
           $NombreSexo=$reg_Sexo['SexoDescripcion'];
           $ListaSexo.= "<option value='".$Sexo."' >".$NombreSexo."</option>";
       }
       $stmtSx2->close();
       #############################################################################################
       # becas
       #############################################################################################
       $ListaBecas='';
       if($v_beca!=null)
       {
          $Sqlbecas="Select * from becas where idbeca=?";
          $stmtBe=$conexion->prepare($Sqlbecas);
          $stmtBe->bind_param("i", $v_beca);
          $stmtBe->execute();
          $Resultbecas=$stmtBe->get_result();
          $reg_becas=  $Resultbecas->fetch_assoc();
          $beca=$reg_becas['idbeca'];
          $NombreBeca=$reg_becas['descripcionbeca'];
          $ListaBecas.="<option value='".$beca."' Selected>".$NombreBeca."</option>";
          $stmtBe->close();

         $Sqlbecas="Select * from becas where idbeca!=?";
         $stmtBe2=$conexion->prepare($Sqlbecas);
         $stmtBe2->bind_param("i", $v_beca);
         $stmtBe2->execute();
         $Resultbecas=$stmtBe2->get_result();
         while($reg_becas=  $Resultbecas->fetch_array())
         {
             $Beca=$reg_becas['idbeca'];
             $NombreBeca=$reg_becas['descripcionbeca'];
             $ListaBecas.= "<option value='".$Beca."' >".$NombreBeca."</option>";
         }
         $stmtBe2->close();
       }
       else
       {
         $Sqlbecas="Select * from becas order by 1 ";
         $Resultbecas=  $conexion->query($Sqlbecas);
         while($reg_becas=  $Resultbecas->fetch_array())
         {
             $Beca=$reg_becas['idbeca'];
             $NombreBeca=$reg_becas['descripcionbeca'];
             $ListaBecas.= "<option value='".$Beca."' >".$NombreBeca."</option>";
         }
       }

       #*****************************************************
       #  Obtener informacion de los parentesco
       #*****************************************************
       $ListaParentesco='';
            if($v_IdParentesco==null){
                 $ListaParentesco.= "<option value=''></option>";
                 $Sql="Select * from parentesco ";
                 $rs=  $conexion->query($Sql);
                 while($reg=  $rs->fetch_array())
                 {
                     $IdParentesco=$reg['IdParentesco'];
                     $DescripcionParentesco=$reg['DescripcionParentesco'];
                     $ListaParentesco.= "<option value='".$IdParentesco."' >".$DescripcionParentesco."</option>";
                 }
            }
            else
            {
                 $Sql="Select * from parentesco where IdParentesco=?";
                 $stmtPa=$conexion->prepare($Sql);
                 $stmtPa->bind_param("i", $v_IdParentesco);
                 $stmtPa->execute();
                 $rs=$stmtPa->get_result();
                 while($reg=  $rs->fetch_array())
                 {
                     $IdParentesco=$reg['IdParentesco'];
                     $DescripcionParentesco=$reg['DescripcionParentesco'];
                     $ListaParentesco.= "<option value='".$IdParentesco."' Selected>".$DescripcionParentesco."</option>";

                 }
                 $stmtPa->close();
                 $Sql="Select * from parentesco where IdParentesco!=?";
                 $stmtPa2=$conexion->prepare($Sql);
                 $stmtPa2->bind_param("i", $v_IdParentesco);
                 $stmtPa2->execute();
                 $rs=$stmtPa2->get_result();
                 while($reg=  $rs->fetch_array())
                 {
                     $IdParentesco=$reg['IdParentesco'];
                     $DescripcionParentesco=$reg['DescripcionParentesco'];
                     $ListaParentesco.= "<option value='".$IdParentesco."' >".$DescripcionParentesco."</option>";

                 }
                 $stmtPa2->close();
            }
       // Estados
       $ListaEstado='';
       $v_descEstado='';
       if($v_Estado=='A') {
          $v_descEstado="Activo";
       }
       if($v_Estado=='I') {
          $v_descEstado="Inactivo";
       }
       $ListaEstado.= "<option value='$v_Estado' Selected>$v_descEstado</option>";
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
    <div class='container'>
      <form id='formulario' name='formulario'  role='form' method='POST' enctype='multipart/form-data' action='ActualizarAlumno.php'>
       <section   style='color:#0080FF; background-color: #FFBF00' ;font-family: Verdana' >
            <h2 align=left>&nbspMODIFICAR ALUMNOS
               <?php echo "<button class='btn btn-primary btn-lg' title='Regresar' style='font-size:20px;color:#0080FF;background-color: #FFBF00;border:none' onClick='window.location=\"ConsultaAlumnos.php\"' type='button'> <span class='glyphicon glyphicon-backward'></span> </button>";?>
               <?php
               echo "<button id='btn_grabar' class='btn btn-primary btn-lg' title='Grabar' onclick='' type='submit' style='font-size:20px;color:#0080FF;background-color: #FFBF00;border:none'><span class='glyphicon glyphicon-floppy-save'></span></button>";
               ?>
               <button class='btn btn-primary btn-lg' title='Limpiar btn-lg' onclick='' type='reset' style='font-size:20px;color:#0080FF;background-color: #FFBF00;border:none'><span class='glyphicon glyphicon-refresh'></span></button>
            </h2>
        </section >


         <div class="form-row">
           <div class="form-group col-md-6">
             <label style='color:#0080FF' for='f_cedula'>&nbsp&nbspId Alumno:&nbsp&nbsp</label>
             <input style='color:#0080FF' type="text" class="form-control" id="IdAlumno" name='IdAlumno' readonly value='<?php echo $v_IdAlumno;?>'>
           </div>
           <div class="form-group col-md-6">
             <label style='color:#0080FF' for='f_cedula'>&nbsp&nbspCédula:&nbsp&nbsp</label>
             <input style='color:#0080FF' type="text" class="form-control" id="Cedula" name='Cedula' readonly value='<?php echo $v_Cedula;?>'>
           </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label style='color:#0080FF'  for="f_apellidos">&nbsp&nbspApellidos: </label>
            <input style='color:#0080FF' type="text" class="form-control" id="Apellidos" name='Apellidos' placeholder="Apellidos" value='<?php echo $v_Apellidos;?>'>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label style='color:#0080FF'  for="f_nombres">&nbsp&nbspNombres:</label>
            <input style='color:#0080FF' type="text"  id="Nombres" name='Nombres' class="form-control" placeholder="Nombres" value='<?php echo $v_Nombres;?>'>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-3">
            <label style='color:#0080FF' for="BirthDay:">BirthDay:</label>
            <input style='color:#0080FF' type='date' class="form-control" id="FechaNacimiento" name='FechaNacimiento' required value='<?php echo $v_FechaNacimiento;?>'>
          </div>
          <div class="form-group col-md-3">
            <label style='color:#0080FF' for="inputState">BirthPlace:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="LugarNacimiento" name='LugarNacimiento' required value='<?php echo $v_LugarNacimiento;?>'>
          </div>
          <div class="form-group col-md-3">
            <label  style='color:#0080FF' for="Sexo">Sexo:</label>
            <select style='color:#0080FF' id='Sexo' name='Sexo' class='form-control input-sm' required' >
                <option value=''>Seleccionar</option>".
                   <?php echo $ListaSexo;?>
            </select>
          </div>
          <div class="form-group col-md-3">
            <label style='color:#0080FF' for="Celular">Celular:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="Celular" name='Celular' required value='<?php echo $v_TelefonoMovil;?>'>
          </div>
        </div>
         <input type='hidden'  id='IdRepresentante' name='IdRepresentante' value='<?php echo $v_IdRepresentante;?>' />
         <div class="form-row">

          <div class="form-group col-md-2">

            <label style='color:#0080FF' for="Representante">Cédula Representante:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="CedulaRepresentante" name='CedulaRepresentante' required value='<?php echo $v_cedulaRepresentante;?>'>
          </div>
          <div class="form-group col-md-1">
            <label style='color:#FFFFFF' for="f_buscar">Buscar</label>
            <button style='color:#0080FF' class='btn btn-primary btn-md' title='' onClick="popup('representante')" type='button'> <span class='glyphicon glyphicon-search' ></span> </button>
          </div>
          <div class="form-group col-md-5">
            <label style='color:#0080FF' for="inputState">Nombre Representante:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="NombreRepresentante" name='NombreRepresentante' required value='<?php echo $v_nombresRepresentante;?>'>
          </div>
          <div class="form-group col-md-4">
            <label style='color:#0080FF' for="inputState">Parentesco:</label>
            <select style='color:#0080FF' id="Parentesco" name='Parentesco' class='form-control input-sm' required="true">
                <option value=''>Seleccionar</option>".
                   <?php echo $ListaParentesco;?>
            </select>


          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label style='color:#0080FF' for="Direccion">Direccion:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="Direccion" name='Direccion' required value='<?php echo $v_Direccion;?>'>
          </div>
          <div class="form-group col-md-3">
            <label style='color:#0080FF' for="inputState">Telefono Convencional:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="TelefonoConvencional" name='TelefonoConvencional' required value='<?php echo $v_Telefono;?>'>
          </div>
          <div class="form-group col-md-3">
            <label  style='color:#0080FF' for="Etnia">Etnia:</label>
            <select  style='color:#0080FF' id='Etnia' name='Etnia' class='form-control input-sm' required >
                <option value=''>Seleccionar</option>
                   <?php echo $ListaEtnias;?>
            </select>
          </div>
        </div>



        <div class="form-row">
          <div class="form-group col-md-5">
            <label style='color:#0080FF' for="Representante">Persona Contacto:</label>
            <input style='color:#0080FF' type='text' class="form-control" id='PersonaContacto' name='PersonaContacto' required value='<?php echo $v_PersonaContacto;?>'>
          </div>
          <div class="form-group col-md-3">
            <label style='color:#0080FF' for="telefonoContacto">Telf Contacto:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="telefonoContacto" name='telefonoContacto' required value='<?php echo $v_PersonaContactoTelefono;?>'>
          </div>
          <div class="form-group col-md-4">
            <label style='color:#0080FF' for="Enfermedad">Enfermedad:</label>
            <input style='color:#0080FF' type='text' class="form-control" id="Enfermedad" name='Enfermedad' required value='<?php echo $v_Enfermedad;?>'>
          </div>
        </div>




        <div class="form-row">
          <div class="form-group col-md-6">
            <label style='color:#0080FF' for="Email:">Email:</label>
            <input style='color:#0080FF' type='text' class="form-control" id='PersonaContacto' name='Email' required value='<?php echo $v_Email;?>'>
          </div>
          <div class="form-group col-md-3">
            <label  style='color:#0080FF' for="Estado">Estado:</label>
            <select  style='color:#0080FF' id='Estado' name='Estado' class='form-control input-sm' required >
                   <?php echo $ListaEstado;?>
            </select>
          </div>
           <div class="form-group col-md-3">
            <label  style='color:#0080FF' for="beca">Beca:</label>
            <select  style='color:#0080FF' id='beca' name='beca' class='form-control input-sm' required >
                   <?php echo $ListaBecas;?>
            </select>
          </div>

         </div>
    </form>
   </div>
 </section>
<p style='font-size:16pt;color:red' id='mi_mensaje' name='mi_mensaje'>  </p>
</body>




