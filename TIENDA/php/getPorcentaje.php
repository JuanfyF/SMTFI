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
        $xIdPorcentaje= $_POST['IdPorcentaje'];
        $sql   ="SELECT * FROM porcentajesRetenciones ".
               " WHERE IdPorcentaje = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $xIdPorcentaje);
        $stmt->execute();
        $rs = $stmt->get_result();
        $row  = mysqli_fetch_assoc($rs);
        echo implode("_;_", $row);
           // echo $sql;
    }


