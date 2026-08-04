<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {

            include("Conexion.php");

            $v_IdAlumno                 = $_POST['IdAlumno'];
            $v_Cedula                   = $_POST['Cedula'];
            $v_Apellidos                = $_POST['Apellidos'];
            $v_Nombres                  = $_POST['Nombres'];
            $v_LugarNacimiento          = $_POST['LugarNacimiento'];
            $v_FechaNacimiento          = $_POST['FechaNacimiento'];
            $v_IdRepresentante          = $_POST['IdRepresentante'];
            $v_IdParentesco             = $_POST['Parentesco'];
            $v_Sexo                     = $_POST['Sexo'];
            $v_Direccion                = $_POST['Direccion'];
            $v_Telefono                 = $_POST['TelefonoConvencional'];
            $v_TelefonoMovil            = $_POST['Celular'];
            $v_PersonaContacto          = $_POST['PersonaContacto'];
            $v_PersonaContactoTelefono  = $_POST['telefonoContacto'];
            $v_Email                    = $_POST['Email'];
            $v_Etnia                    = $_POST['Etnia'];
            $v_foto                     = '';
            $v_Enfermedad               = $_POST['Enfermedad'];
            $v_Estado                   = $_POST['Estado'];
            $v_Beca                     = $_POST['beca'];

            $stmt=$conexion->prepare("update alumnos set Apellidos=?,Nombres=?,LugarNacimiento=?,FechaNacimiento=?,IdRepresentante=?,IdParentesco=?,Sexo=?,direccion1=?,TelefonoConvencional1=?,TelefonoMovil=?,PersonaContacto=?,PersonaContactoTelefono=?,Mail=?,idEtnia=?,Enfermedades=?,Estado=?,IdBeca=? where IdAlumno=?");
            $stmt->bind_param("sssssiissssssisssi",$v_Apellidos,$v_Nombres,$v_LugarNacimiento,$v_FechaNacimiento,$v_IdRepresentante,$v_IdParentesco,$v_Sexo,$v_Direccion,$v_Telefono,$v_TelefonoMovil,$v_PersonaContacto,$v_PersonaContactoTelefono,$v_Email,$v_Etnia,$v_Enfermedad,$v_Estado,$v_Beca,$v_IdAlumno);

            if ($stmt->execute())
            {
                 header('Location:Mensajes.php?mensaje=Alumno grabado exitosamente&Destino=ConsultaAlumnos.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }

            $conexion->close();
        }
