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
        $v_usuario              =   $_SESSION['user'];
        $v_TipDoc               =   $_POST['IdTipDoc'];
        $v_CedulaRuc            =   $_POST['NumDoc'];
        $v_Apellidos            =   $_POST['NombreCliente'];
        $v_Nombres              =   '.';
        $v_Telefonos            =   $_POST['Telefonos'];
        $v_Direccion            =   $_POST['Direccion'];
        $v_Email                =   $_POST['Email'];
        $v_Estado               =   'A';

        $stmt = $conexion->prepare("INSERT INTO clientes (IdCliente,IdTipoDocumento,CedulaRUC,Apellidos,Telefonos,
                                           Direccion,Email,Estado,aud_usuario_proc,aud_fecha_proc)
                         VALUES (0,?,?,?,?,?,?,?,?,now())");
        $stmt->bind_param("isssssss", $v_TipDoc, $v_CedulaRuc, $v_Apellidos, $v_Telefonos,
 $v_Direccion, $v_Email, $v_Estado, $v_usuario);
            if ($stmt->execute())
            {
               $last_id=$conexion->insert_id;
               $stmt2 = $conexion->prepare("SELECT IdCliente,CedulaRUC FROM clientes WHERE IdCliente = ?");
               $stmt2->bind_param("i", $last_id);
               $stmt2->execute();
               $rs = $stmt2->get_result();
               $reg = $rs->fetch_assoc();
               echo implode("_;_", $reg);
               $stmt2->close();
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            //$conexion->close();

        }
