<?php

    session_start();
      if(!isset($_SESSION["user"]))
      {
        echo '';
        exit;
      }
      include("Conexion.php");
        $Alumno=$_POST["Alumno"];
        $contador=0;
        $Respuesta = null;
        $regId=null;
        $StrUsuario='';
        $Sql="select * from alumnos where cedula=?";
        $stmt= $conexion->prepare($Sql);
        $stmt->bind_param("s", $Alumno);
        $stmt->execute();
        $Result= $stmt->get_result();
        while($reg=  mysqli_fetch_array($Result))
        {
            $regCedula=$reg["cedula"];
            $StrEstudiante=$reg["Apellidos"].' '.$reg["Nombres"];
            $contador++;

        }


           if($contador==0)
            {
              $StrUsuario='';
            }
           else{

           }

          echo $StrUsuario;


