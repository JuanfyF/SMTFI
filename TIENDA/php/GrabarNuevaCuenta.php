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

        $v_usuarioGraba            = $_SESSION['user'];
        $IdNivel                   = $_POST['Nivel'];
        $Prefijo                   = $_POST['prefijo'];
        $CuentaContable            = $Prefijo.$_POST['NumeroCuenta'];
        $CodigoTipoCuenta          = $_POST['TipoCuenta'];
        $CuentaDetalle             = $_POST['rs'];
        $Imputable                 = $CuentaDetalle;
        $DescripcionCuentaContable = $_POST['NombreCuentaContable'];
        $Anio                   = $_POST['anio'];
        $Saldo                  = 0;
        $Estado                 = 'A';
        $UsuarioIngreso         = $v_usuarioGraba;
        $CuentaContablePadre    = $Prefijo;


        $SqlInsert="insert into conplancuentas values(1, ?, ?, ?, ?, ?, ?, ?, 0, ?, now(), ?, null, null, ?)";
        $stmt=$conexion->prepare($SqlInsert);
        $stmt->bind_param("sssssssssss", $IdNivel, $CuentaContable, $CodigoTipoCuenta, $Imputable, $CuentaDetalle, $DescripcionCuentaContable, $Anio, $Estado, $UsuarioIngreso, $CuentaContablePadre);

            if ($stmt->execute()==TRUE)
            {
               header('Location:Mensajes.php?mensaje=Cuenta Contable grabada exitosamente&Destino=ConsultaPlanCuentas.php' );
            }
            else
            {
                echo "Error: ".$SqlInsert."<br>".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }
