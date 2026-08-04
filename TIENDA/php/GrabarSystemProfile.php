<?php

  session_start();
  require_once __DIR__ . '/csrf.php';
  if(!isset($_SESSION['user']))
  {
          header("location:../index.php");
  }
  else
  {
      verify_csrf();
      include("Conexion.php");
     $ruc                     = $_POST['ruc'];
     $nombreEmpresa           = $_POST['nombre'];
     $Direccion               = $_POST['direccion'];
     $Telefonos               = $_POST['Telefonos'];
     $Iva 		                = $_POST['iva'];
     $SoloEfectivo            = $POST['soloEfectivo'];
     $v_usuarioGraba          = $_SESSION['user'];
     $xsoloEfectivo           = $_POST['soloEfectivo'];
     $xasignarCajero          = $_POST['asignarCajero'];
     $xdenominacionMonedas    = $_POST['denominacionMonedas'];
     $xnombreGerente          = $_POST['repLegal'];
     $xEmail                  = $_POST['email'];
     $xNombreComercial        = $_POST['nombreComercial'];

      $SqlUpdate="update systemprofile set   RUC                  =       ?,
                                          NombreEmpresa           =       ?,
                                          Gerente                 =       ?,
                                          NombreComercial         =       ?,
                                          Direccion               =       ?,
                                          Iva                     =        ?,
                                          Telefonos               =       ?,
                                          aud_usuario_proc        =       ?,
                                          aud_fecha_proc          =        now() ,
                                          SoloEfectivo            =       ?,
                                          AsignarCajero           =       ?,
                                          DenominacionMonedas    =        ?,
                                          email                  =        ? ";
      $stmt=$conexion->prepare($SqlUpdate);
      $stmt->bind_param("sssssdssssss", $ruc, $nombreEmpresa, $xnombreGerente, $xNombreComercial, $Direccion, $Iva, $Telefonos, $v_usuarioGraba, $xsoloEfectivo, $xasignarCajero, $xdenominacionMonedas, $xEmail);



          if ($stmt->execute()==TRUE)
          {
            header('Location:Mensajes.php?mensaje=Autor actualizado exitosamente&Destino=../inicio/menu.php');
          }
          else
          {
              echo "Error: ".$SqlUpdate."<br>".$stmt->error;
          }
          $stmt->close();
          $conexion->close();
      }

