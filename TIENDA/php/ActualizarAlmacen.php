<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        include("Conexion.php");
        $IdAlmacen               = $_POST['IdAlmacen'];
        $v_usuarioGraba          = $_SESSION['user'];
        $v_NombreAlmacen         = $_POST['NombreAlmacen'];
        $v_IdPunto               = $_POST['IdPunto'];
        $v_Direccion             = $_POST['Direccion'];
        $v_Telefonos            = $_POST['Telefonos'];
        $v_estado               = $_POST['Estado'];

        $stmt=$conexion->prepare("update almacenes set DescripcionAlmacen=?,IdPunto=?,DireccionAlmacen=?,TelefonosAlmacen=?,EstadoAlmacen=?,aud_usuario_proc=?,aud_fecha_proc=now() where IdAlmacen=?");
        $stmt->bind_param("ssssssi",$v_NombreAlmacen,$v_IdPunto,$v_Direccion,$v_Telefonos,$v_estado,$v_usuarioGraba,$IdAlmacen);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Autor actualizado exitosamente&Destino=ConsultaAlmacenes.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
