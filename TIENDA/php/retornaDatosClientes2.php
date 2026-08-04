<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       include("Conexion.php");
        $_usuario=$_SESSION['user'];
        $v_criterio= $_POST['CedulaCliente'];


        $sql   ="select IdCliente as Id,CedulaRUC as Ruc,concat(ifnull(Apellidos,''),ifnull(Nombres,'')) as Nombres,
                Telefonos as Telefono, email,Direccion,IdTipoDocumento from clientes where CedulaRuc=?";
        $stmt=$conexion->prepare($sql);
        $stmt->bind_param("s", $v_criterio);
        $stmt->execute();
        $rs=$stmt->get_result();
        $registro =  $rs->fetch_assoc();
        if($registro['Id']==null)
        {
                echo 0;
        }
        else
        {
            echo implode("_;_", $registro);
        }


  }


