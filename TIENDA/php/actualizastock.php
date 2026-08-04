<!DOCTYPE html>
<html>
<head>
<title>

</title>
</head>
<body>
<?php
   session_start();

   if(!isset($_SESSION['user']))
   {
       header("location:../index.php");
       exit;
   }

   include('Conexion.php');

    $j=0;
    $stmtSelect=$conexion->prepare('SELECT * FROM referencias');
    $stmtSelect->execute();
    $rs=$stmtSelect->get_result();

    while($reg = mysqli_fetch_array($rs))
    {
          echo 'Procesando';echo '<br>';
          echo htmlspecialchars($reg['IdReferencia']);echo '<br>';
      $stmtStock=$conexion->prepare('SELECT * FROM stock WHERE IdReferencia = ?');
      $idRef=$reg['IdReferencia'];
      $stmtStock->bind_param("i",$idRef);
      $stmtStock->execute();
      $rs2=$stmtStock->get_result();
      $reg2 = mysqli_fetch_assoc($rs2);
      echo htmlspecialchars($reg2['IdReferencia']);
      if($reg2['IdReferencia']==null)
      {
        $stmtInsert=$conexion->prepare('INSERT INTO stock VALUES(1,1,?,0)');
        $stmtInsert->bind_param("i",$idRef);
        $resultado=$stmtInsert->execute();
        echo "Grabado en stock ".htmlspecialchars($reg['IdReferencia']);
        $j++;
        echo $j;
      }
      else
      {
        echo "ya existia Grabado en stock ".htmlspecialchars($reg['IdReferencia']);
      }
    }
    echo '<br>';
    echo $j." Articulos grabados";


 ?>
</body>
</html>
