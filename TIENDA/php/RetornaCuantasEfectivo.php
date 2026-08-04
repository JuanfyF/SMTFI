<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       include("Conexion.php");
       $IdAsignacion= $_POST['IdAsignacion'];

       $stmt1 = $conexion->prepare("select * from controlcaja where IdAsignacion=?");
       $stmt1->bind_param("i", $IdAsignacion);
       $stmt1->execute();
       $rs = $stmt1->get_result();
       $regControlCaja = mysqli_fetch_assoc($rs);
       $IdCaja         = $regControlCaja['Caja'];
       $IdCajero       = $regControlCaja['Cajero'];

       $stmt2 = $conexion->prepare("select count(*) as Cantidad from movta,formapagofactura where movta.IdMov = formapagofactura.IdMovta and movta.TipDoc = 1 and movta.IdAsignacion= ? and formapagofactura.IdFormapago = 1");
       $stmt2->bind_param("i", $IdAsignacion);
       $stmt2->execute();
       $rsCantidadVentasEfectivo = $stmt2->get_result();
       $regCantVtasEfectivo=mysqli_fetch_assoc($rsCantidadVentasEfectivo);
       $xCantVtasEfectivoFacturas = $regCantVtasEfectivo['Cantidad'];

       $stmt3 = $conexion->prepare("select count(*) as Cantidad from movta,formapagofactura where movta.IdMov = formapagofactura.IdMovta and movta.TipDoc = 3 and movta.IdAsignacion= ? and formapagofactura.IdFormapago = 1");
       $stmt3->bind_param("i", $IdAsignacion);
       $stmt3->execute();
       $rsCantidadNCEfectivo = $stmt3->get_result();
       $regCantNCEfectivo=mysqli_fetch_assoc($rsCantidadNCEfectivo);
       $xCantVtasNCEfectivo = $regCantNCEfectivo['Cantidad'];



       echo $xCantVtasEfectivo;

    }


