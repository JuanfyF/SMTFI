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
        $xUsuarioGraba          = $_SESSION['user'];
        $xNombreColegio         = $_POST['nombre'];
        $xNombreContacto        = $_POST['nombreContacto'];
        $xDireccion             = $_POST['direccion'];
        $xCiudad                = $_POST['Ciudad'];
        $xTelefonos             = $_POST['Telefonos'];
        $xEmail                 = $_POST['email'];
        $xPorcentaje            = $_POST['porcentaje'];
        if (is_null($xPorcentaje))
        {
            $xPorcentaje=0;
        }
        $stmt=$conexion->prepare("insert into colegios values('0',?,?,?,?,?,?,'A')");
        $stmt->bind_param("ssssss",$xNombreColegio,$xNombreContacto,$xCiudad,$xDireccion,$xTelefonos,$xEmail);
            if ($stmt->execute())
            {
               $lastColegio=$conexion->insert_id;
               $stmt2=$conexion->prepare("INSERT INTO referenciacolegio VALUES(?,?,?)");
               $stmt2->bind_param("ids",$lastColegio,$xPorcentaje,"A");
               if ($stmt2->execute())
               {
                  header('Location:Mensajes.php?mensaje=Colegio grabado exitosamente&Destino=ConsultaColegios.php' );
                }
                else
                {
                     echo "Error: ".$conexion->error;
                }
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
