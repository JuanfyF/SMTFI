<?php

    session_start();
      if(!isset($_SESSION["user"]))
      {
        echo '';
        exit;
      }
      include("Conexion.php");
		    $IdUsuario=$_POST["Usuario"];
        $contador=0;
        $Respuesta = null;
        $regId=null;
        $StrUsuario='';
        $Sql="select * from admusuarios where UserName=?";
        $stmt= $conexion->prepare($Sql);
        $stmt->bind_param("s", $IdUsuario);
        $stmt->execute();
        $Result= $stmt->get_result();
        while($reg=  mysqli_fetch_array($Result))
        {
            $regId=$reg["UserName"];
            $StrUsuario=$reg["ApellidosUsuario"].' '.$reg["NombresUsuario"];
            $contador++;

        }


           if($contador==0)
            {
              $StrUsuario='';
            }
           else{

           }

          echo $StrUsuario;


