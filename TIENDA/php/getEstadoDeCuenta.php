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
       $v_criterio1= $_POST['IdRepresentante'];
       $v_criterio2= $_POST['IdEstudiante'];

       $Sql="select c.DescripcionTipoObligacion as NombreObligacion,
                    b.SecuencialObligacion as Secuencia,
                    b.DescripcionObligacion as DescripcionObligacion,
                    b.valor as Valor,b.ValorPagado as valorPagado,
                    b.ValorPendiente as valorPendiente,
                    b.FechaRegistroPago as FechaPago
               from registromatricula a, registroobligaciones b, tipoobligacion c
              where a.idRegistroMatricula = b.IdRegistroMatricula
                and a.IdRepresentante= ?
                and a.IdAlumno   = ?
                and b.IdTipoObligacion = c.IdTipoObligacion ";


       $stmt = $conexion->prepare($Sql);
       $stmt->bind_param("ii", $v_criterio1, $v_criterio2);
       $stmt->execute();
       $rs = $stmt->get_result();
       while ($reg= mysqli_fetch_assoc($rs) )
       {
          $arreglo['data'][]= $reg;

       }
          echo json_encode($arreglo);

      }


