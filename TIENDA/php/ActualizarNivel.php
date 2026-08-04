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



           $v_IdNivel     = $_POST['IdNivel'];
           $v_DescNivel   = $_POST['DescripcionNivel'];
           $v_Matricula   = $_POST['ValorMatricula'];
           $v_Pension     = $_POST['ValorPension'];
           $v_Estado      = $_POST['Estado'];



            $stmt = $conexion->prepare("UPDATE niveles SET NivelDescripcion = ?, ValorMatricula = ?, ValorPension = ?, Estado = ? WHERE IdNivel = ?");
            $stmt->bind_param("sddsi", $v_DescNivel, $v_Matricula, $v_Pension, $v_Estado, $v_IdNivel);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Nivel actualizado exitosamente&Destino=ConsultaNiveles.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
