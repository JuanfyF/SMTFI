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
       $xIdCliente     =   $_REQUEST['IdCliente'];
       $xUsuario       =   $_SESSION["user"];
       $xTipDoc               = $_POST['IdTipoDocumento'];
       $xCedulaRuc            = $_POST['CedulaRUC'];
       $xApellidos            = $_POST['Apellidos'];
       $xNombres              = $_POST['Nombres'];
       $xNombreComercial      = $_POST['RazonSocial'];
       $xFechaNac             = $_POST['FecNac'];
       $xTelefonos            = $_POST['Telefonos'];
       $xDireccion            = $_POST['Direccion'];
       $xCiudad               = $_POST['Ciudad'];
       $xIdPais               = $_POST['IdPais'];
       $xEmail                = $_POST['Email'];
       $xEstado               = $_POST['Estado'];

        $stmt = $conexion->prepare("UPDATE clientes SET Apellidos = ?, Nombres = ?, NombreComercial = ?, FechaNacimiento = ?, Telefonos = ?, Direccion = ?, Ciudad = ?, Pais = ?, Email = ?, aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdCliente = ?");
        $stmt->bind_param("sssssssisii", $xApellidos, $xNombres, $xNombreComercial, $xFechaNac, $xTelefonos, $xDireccion, $xCiudad, $xIdPais, $xEmail, $xUsuario, $xIdCliente);


            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Cliente actualizado exitosamente&Destino=ConsultaClientes.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
