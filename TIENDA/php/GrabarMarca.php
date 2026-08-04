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
        $v_usuarioGraba         = $_SESSION['user'];
        $v_NombreMarca          = $_POST['nombremarca'];
        $v_EstadoMarca          = $_POST['estadomarca'];

        $SqlInsert="insert into marcas values(0, ?, ?, ?, now())";
        $stmt=$conexion->prepare($SqlInsert);
        $stmt->bind_param("sss", $v_NombreMarca, $v_EstadoMarca, $v_usuarioGraba);

            if ($stmt->execute()==TRUE)
            {
               header('Location:Mensajes.php?mensaje=Marca grabado exitosamente&Destino=ConsultaMarcas.php' );
            }
            else
            {
                echo "Error: ".$SqlInsert."<br>".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }
