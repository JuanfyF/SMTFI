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
        $v_criterio= $_POST['Criterio'];
        $x_anio = $_POST['Anio'];
        $x_TipoCuenta = $_POST['TipoCuenta'];

        $html='';
        $sql   ="SELECT CuentaContable AS CuentaContable, DescripcionCuentaContable AS DescripcionCuentaContable".
                "  FROM  conplancuentas ".
                " WHERE (DescripcionCuentaContable like ? or CuentaContable LIKE ?)".
                "   AND Anio = ? ".
                "   AND CodigoTipoCuenta = ? ";

        $stmt = $conexion->prepare($sql);
        $like = "%".$v_criterio."%";
        $stmt->bind_param("ssss", $like, $like, $x_anio, $x_TipoCuenta);
        $stmt->execute();
        $rs = $stmt->get_result();

        while($row = mysqli_fetch_array($rs))
        {
            $html.="<a href='#' class='list-group-item' lCuentaContable='".htmlspecialchars(utf8_encode($row['CuentaContable']), ENT_QUOTES, 'UTF-8')."' nombreCuentaContable=".htmlspecialchars($row['DescripcionCuentaContable'], ENT_QUOTES, 'UTF-8').">".htmlspecialchars($row['CuentaContable'], ENT_QUOTES, 'UTF-8').' | '.htmlspecialchars($row['DescripcionCuentaContable'], ENT_QUOTES, 'UTF-8')."</a>";
        }

        echo $html;
    }
