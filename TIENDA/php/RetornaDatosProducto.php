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
        $v_criterio= $_POST['Codigo'];
        $xIdAlmacen = $_SESSION['idalmacen'];
        $sql   ="select referencias.IdReferencia, CodigoBarra,DescripcionReferencia,Pvp,CargaIva,Iva,pvpfinal from referencias,systemprofile,stock where referencias.IdReferencia=?".
                " and referencias.idreferencia = stock.idreferencia ".
                "   and systemprofile.idempresa= ?".
                "   and stock.idalmacen = systemprofile.idempresa ";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("si", $v_criterio, $xIdAlmacen);
        $stmt->execute();
        $rs = $stmt->get_result();
        $registro =  mysqli_fetch_assoc($rs);
        if($registro['IdReferencia']==null)
        {
            $sql2   ="select referencias.IdReferencia, CodigoBarra,DescripcionReferencia,Pvp,CargaIva,Iva,pvpfinal from referencias,systemprofile,stock where CodigoBarra=?".
                " and referencias.idreferencia = stock.idreferencia ".
                "   and systemprofile.idempresa= ?".
                "   and stock.idalmacen = systemprofile.idempresa ";
            $stmt2 = $conexion->prepare($sql2);
            $stmt2->bind_param("si", $v_criterio, $xIdAlmacen);
            $stmt2->execute();
            $rs2 = $stmt2->get_result();
            $registro2   =  mysqli_fetch_assoc($rs2);
            if($registro2['IdReferencia']==null)
            {
                echo 0;
            }
            else
            {
                echo implode("_;_", $registro2);
            }
        }
        else
        {
            echo implode("_;_", $registro);

        }


  }
