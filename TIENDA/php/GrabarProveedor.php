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
        $v_usuarioGraba         = $_SESSION['user'];
        $v_RUC                  = $_POST['ruc'];
        $v_DescripcionProveedor = $_POST['nombre'];
        $v_Direccion            = $_POST['direccion'];
        $v_IdCiudad             = $_POST['ciudad'];
        $v_Email                = $_POST['email'];
        $v_Telefonos            = $_POST['Telefonos'];
        $v_EstadoProveedor      = $_POST['Estado'];

        $stmt = $conexion->prepare("SELECT * FROM proveedores WHERE RUC = ?");
        $stmt->bind_param("s", $v_RUC);
        $stmt->execute();
        $rs = $stmt->get_result();
        $sqlNumReg  = mysqli_num_rows($rs);
        if ($sqlNumReg > 0)
        {
            $regProv= mysqli_fetch_assoc($rs);
            header('Location:Mensajes.php?mensaje=RUC '.$regProv['RUC'].'-'.$regProv['DescripcionProveedor'].' ya existe ingresado&Destino=ConsultaProveedores.php' );
        }
        else
        {
                $stmt2 = $conexion->prepare("INSERT INTO proveedores VALUES (0, ?, ?, ?, ?, ?, ?, ?, ?, now())");
                $stmt2->bind_param("sssssssss", $v_RUC, $v_DescripcionProveedor, $v_Direccion, $v_IdCiudad, $v_Email, $v_Telefonos, $v_EstadoProveedor, $v_usuarioGraba);

                    if ($stmt2->execute())
                    {
                       header('Location:Mensajes.php?mensaje=Usuario grabado exitosamente&Destino=ConsultaProveedores.php' );
                    }
                    else
                    {
                        echo "Error: ".$conexion->error;
                    }
                    $stmt2->close();
        }
        $stmt->close();
        $conexion->close();
     }
