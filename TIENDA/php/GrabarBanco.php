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
        $v_Nombrebanco         = $_POST['nombrebanco'];
        $v_Estadobanco         = $_POST['estadobanco'];
        $v_idbanco              = 0;
        $sqlConsulta="select max(IdBanco) maxbanco from bancos ";
        $ResultSet=  mysqli_query($conexion, $sqlConsulta);
        $reg = mysqli_fetch_assoc($ResultSet);
        $v_idbanco = $reg["maxbanco"]+1;

        $stmt = $conexion->prepare("INSERT INTO bancos VALUES(?, ?, ?)");
        $stmt->bind_param("iss", $v_idbanco, $v_Nombrebanco, $v_Estadobanco);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=banco grabado exitosamente&Destino=ConsultaBancos.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
