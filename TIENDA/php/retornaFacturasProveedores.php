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
        $html='';
        $sql   ="SELECT a.IdFacturaProveedor Factura,a.subtotal SubTotal,a.iva Iva,a.total Total,a.IdFacturaProveedorSRI SRI,".
                     "  b.descripcionProveedor NombreProveedor FROM factprov a ".
                " INNER JOIN proveedores b ON b.idproveedor = a.idproveedor ".
                " AND a.idFacturaProveedor NOT IN (SELECT IdFactURAProveedor FROM Retenciones ".
                                                    " WHERE estado = 'A') ".
                  " AND ( b.DescripcionProveedor LIKE ?)";

        $stmt = $conexion->prepare($sql);
        $like = "%".$v_criterio."%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $rs = $stmt->get_result();

        while($row = mysqli_fetch_array($rs))
        {
            $html.="<a href='#' class='list-group-item' IdFactura='".htmlspecialchars($row['Factura'], ENT_QUOTES, 'UTF-8')."' SubTotal='".htmlspecialchars($row['SubTotal'], ENT_QUOTES, 'UTF-8')."' Iva='".htmlspecialchars($row['Iva'], ENT_QUOTES, 'UTF-8')."' NombreProveedor='".htmlspecialchars($row['NombreProveedor'], ENT_QUOTES, 'UTF-8')."' Sri='".htmlspecialchars($row['SRI'], ENT_QUOTES, 'UTF-8')."' Total='".htmlspecialchars($row['Total'], ENT_QUOTES, 'UTF-8')."' value='".htmlspecialchars($row['NombreProveedor'], ENT_QUOTES, 'UTF-8')."'>".htmlspecialchars($row['NombreProveedor'], ENT_QUOTES, 'UTF-8').'| Fact. SRI: '.htmlspecialchars($row['SRI'], ENT_QUOTES, 'UTF-8').' | No.Interno: '.htmlspecialchars($row['Factura'], ENT_QUOTES, 'UTF-8').' | Total:'.htmlspecialchars($row['Total'], ENT_QUOTES, 'UTF-8').' | Iva: '.htmlspecialchars($row['Iva'], ENT_QUOTES, 'UTF-8')."</a>";
        }

        echo $html;
    }
