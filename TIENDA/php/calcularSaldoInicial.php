<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       header('Content-Type: text/html; charset=UTF-8');
       include("Conexion.php");
       $_usuario=$_SESSION['user'];
       $xIdAlmacen = $_SESSION['idalmacen'];
       $xFechaInicio = $_POST['fechaInicio'];
       $xItem        = $_POST['IdReferencia'];
       $xSaldoInicial=0;

        $strSQl="SELECT IFNULL(SUM(CantidadTrx*Signo),0) as saldoInicial FROM histrx, traslados
                  WHERE histrx.idreferencia = ?
                    AND histrx.idcodigotraslado = traslados.idcodigotraslado
                    AND fechatrx <= ?
                    AND histrx.IdAlmacen = ? ";
        $stmt = $conexion->prepare($strSQl);
        $stmt->bind_param("isi", $xItem, $xFechaInicio, $xIdAlmacen);
        $stmt->execute();
        $rs = $stmt->get_result();
          while ($reg= mysqli_fetch_assoc($rs) )
          {
            $xSaldoInicial= $reg['saldoInicial'];
          }

         echo $xSaldoInicial;

      }


