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


            $v_IdRepresentante=$_POST['IdRepresentante'];
            $v_Cedula=$_POST['Cedula'];
            $v_Apellidos=$_POST['Apellidos'];
            $v_Nombres=$_POST['Nombres'];
            $v_Direccion=$_POST['Direccion'];
            $v_Telefonos=$_POST['Telefonos'];
            $v_Celular=$_POST['Celular'];
            $v_Email=$_POST['Email'];
            $v_Estado=$_POST['Estado'];

            $stmt = $conexion->prepare("UPDATE representantes SET apellidos = ?, nombres = ?, direccion = ?, telefonos = ?, celular = ?, estado = ?, mail = ? WHERE IdRepresentante = ?");
            $stmt->bind_param("sssssssi", $v_Apellidos, $v_Nombres, $v_Direccion, $v_Telefonos, $v_Celular, $v_Estado, $v_Email, $v_IdRepresentante);


            if ($stmt->execute())
            {
                 header('Location:Mensajes.php?mensaje=Representante actualizado exitosamente&Destino=ConsultaRepresentantes.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }

            $stmt->close();
            $conexion->close();
        }
