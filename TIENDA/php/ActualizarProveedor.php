<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        require_once __DIR__ . '/csrf.php';
        verify_csrf();
        include("Conexion.php");
       $IdProveedor   = $_POST['IdProveedor'];
       $ruc           = $_POST['ruc'];
       $DescProveedor = $_POST['nombre'];
       $Direccion     = $_POST['direccion'];
       $IdCiudad      = $_POST['ciudad'];
       $Email         = $_POST['email'];
       $Telefonos     = $_POST['Telefonos'];
       $Estado        = $_POST['Estado'];
       $v_usuarioGraba         =   $_SESSION['user'];

        $stmt = $conexion->prepare("UPDATE proveedores SET RUC = ?, DescripcionProveedor = ?, Direccion = ?, IdCiudad = ?, Email = ?, Telefonos = ?, EstadoProveedor = ?, aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdProveedor = ?");
        $stmt->bind_param("sssissssi", $ruc, $DescProveedor, $Direccion, $IdCiudad, $Email, $Telefonos, $Estado, $v_usuarioGraba, $IdProveedor);



            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Proveedor actualizado exitosamente&Destino=ConsultaProveedores.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
