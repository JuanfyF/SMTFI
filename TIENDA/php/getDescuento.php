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
        //*********************************
        // Obtener periodo lectivo
        //*********************************
        //$sql="SELECT * from systemprofile ";
        //$rs       =  mysqli_query($conexion, $sql);
        //$registro =  mysqli_fetch_assoc($rs);
        //$periodoLectivo = $registro['PeriodoLectivoActual'];
        /*********************************
        *   Obtener IdRegistroMatricula
        *********************************/
        $descuento=0;
        $v_criterio= $_POST['IdColegio'];
        if($v_criterio==null){
            $v_criterio=0;
        }
        $sql       ="select * from referenciacolegio where IdColegio= ? and EstadoReferencia='A'";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $v_criterio);
        $stmt->execute();
        $rs = $stmt->get_result();
        $registro =  mysqli_fetch_assoc($rs);
        $descuento=  $registro['PorcentajeDescuento'];
        if($descuento==null)
        {
            $descuento=0;
        }



      }
      echo $descuento;


