<?php



    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        include("Conexion.php");
       $xIdColegio     =   $_POST['IdInstitucion'];
       $xUsuario       =   $_SESSION["user"];

       $xDescripcionColegio  = $_POST['nombre'];
       $xContactoColegio     = $_POST['nombreContacto'];
       $xCiudad              = $_POST['Ciudad'];
       $xDireccionColegio    = $_POST['direccion'];
       $xTelefonos           = $_POST['Telefonos'];
       $xEmail               = $_POST['email'];
       $xPorcentaje          = $_POST['porcentaje'];
       $xEstado              = $_POST['Estado'];

       $stmt=$conexion->prepare("update colegios set DescripcionColegio=?,ContactoColegio=?,Ciudad=?,DireccionColegio=?,TelefonosColegio=?,Ciudad=?,Email=?,EstadoColegio=? where IdColegio=?");
       $stmt->bind_param("ssssssssi",$xDescripcionColegio,$xContactoColegio,$xCiudad,$xDireccionColegio,$xTelefonos,$xCiudad,$xEmail,$xEstado,$xIdColegio);

            if ($stmt->execute())
            {

                $stmt2=$conexion->prepare("update referenciacolegio set PorcentajeDescuento=? where IdColegio=?");
                $stmt2->bind_param("si",$xPorcentaje,$xIdColegio);
                if ($stmt2->execute())
                {
                  header('Location:Mensajes.php?mensaje=Colegio actualizado exitosamente&Destino=ConsultaColegios.php' );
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
        ?>

