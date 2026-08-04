<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       include("Conexion.php");

        $_usuario= $_SESSION['user'];
        $xusuario= $_POST['Usuario'];
        $retorno=0;

        $sql="select * from admusuarios where UserName =?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $xusuario);
        $stmt->execute();
        $rsUsuario = $stmt->get_result();
        $regUsuario=mysqli_fetch_assoc($rsUsuario);
        $xIdUsuario= $regUsuario['IdUsuario'];
        $xUserName = $regUsuario['UserNmae'];
        #---- comprueba ----------------------
        $sql2="select * from controlcaja where IdCajero=? and EstadoAsignacion='A'";
        $stmt2 = $conexion->prepare($sql2);
        $stmt2->bind_param("i", $xIdUsuario);
        $stmt2->execute();
        $rs2 = $stmt2->get_result();
        $regControl=mysqli_fetch_assoc($rs2);
        //$xregIdUsuario=$regControl['IdCajero'];
        //echo $sql2;
        if($regControl['IdCajero']==null)
        {
           echo 0;
        }
        else
        {
           echo 1;
        }
  }
