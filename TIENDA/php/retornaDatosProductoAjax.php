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
        $v_IdAlmacen = $_SESSION['idalmacen'];
        $html='';
        $sql   ="select IdReferencia, CodigoBarra,DescripcionReferencia,Pvp,CargaIva,Iva,pvpfinal
                 from   referencias,systemprofile where DescripcionReferencia like ?".
                 " AND   systemprofile.IdEmpresa=?";
        $stmt = $conexion->prepare($sql);
        $like = "%".$v_criterio."%";
        $stmt->bind_param("si", $like, $v_IdAlmacen);
        $stmt->execute();
        $rs = $stmt->get_result();
        while($row= mysqli_fetch_array($rs))
        {
             $html.="<a href='#' class='list-group-item' IdRef='".htmlspecialchars($row['IdReferencia'], ENT_QUOTES, 'UTF-8')."' codigoBarra='".htmlspecialchars($row['CodigoBarra'], ENT_QUOTES, 'UTF-8')."' descProducto='".htmlspecialchars($row['DescripcionReferencia'], ENT_QUOTES, 'UTF-8')."' pvp='".htmlspecialchars($row['Pvp'], ENT_QUOTES, 'UTF-8')."' cargaIva='".htmlspecialchars($row['CargaIva'], ENT_QUOTES, 'UTF-8')."' Iva='".htmlspecialchars($row['Iva'], ENT_QUOTES, 'UTF-8')."' PvpFinal='".htmlspecialchars($row['pvpfinal'], ENT_QUOTES, 'UTF-8')."'>".htmlspecialchars($row['DescripcionReferencia'], ENT_QUOTES, 'UTF-8')."</a>";
        }

        echo $html;

  }
