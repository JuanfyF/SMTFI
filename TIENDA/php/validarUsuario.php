<?php
  session_start();
  require_once __DIR__ . '/csrf.php';
  require_once __DIR__ . '/Security/RateLimiter.php';
  require_once __DIR__ . '/Security/SecurityLogger.php';

  verify_csrf();

  $_usuario=$_POST['usuario'];
  $_clave= $_POST['inputPassword'];
  $_idalmacen = $_POST['almacen'];

  $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
  $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

  $rateLimiter = new \Security\RateLimiter();
  $logger = new \Security\SecurityLogger();

  if ($rateLimiter->isLocked($_usuario)) {
    $remaining = $rateLimiter->getRemainingTime($_usuario);
    $logger->logRateLimit($_usuario, $ip);
    echo '<script>alert("Cuenta bloqueada. Intente de nuevo en ' . $remaining . ' segundos.");location.href="../index.php?error=2" </script>';
    exit;
  }

  if($_usuario!='' && $_clave!='')
  {
    include('Conexion.php');
    $StrSql="select * from admusuarios where UserName=?";
    $stmt= $conexion->prepare($StrSql);
    $stmt->bind_param("s", $_usuario);
    $stmt->execute();
    $ResultSet= $stmt->get_result();
    $nreg= $ResultSet->num_rows;
    if ($nreg>0)
    {
      $row= $ResultSet->fetch_assoc();
      if(password_verify($_clave, $row['Password']))
      {
        $rateLimiter->reset($_usuario);
        $_SESSION["user"]= $_usuario;
        $_SESSION['idalmacen']=$_idalmacen;
        $logger->logLoginAttempt($_usuario, true, $ip, $userAgent);
        echo '<script>location.href="../inicio/menu.php" </script>';
      }
      else
      {
        $attempts = $rateLimiter->recordAttempt($_usuario);
        $logger->logLoginAttempt($_usuario, false, $ip, $userAgent);
        $msg = $attempts > 0 ? " (Intentos restantes: $attempts)" : "";
        echo '<script>alert("Usuario o contraseña incorrectos.$msg");location.href="../index.php?error=1" </script>';
      }
    }
    else
    {
      $attempts = $rateLimiter->recordAttempt($_usuario);
      $logger->logLoginAttempt($_usuario, false, $ip, $userAgent);
      $msg = $attempts > 0 ? " (Intentos restantes: $attempts)" : "";
      echo '<script>alert("Usuario o contraseña incorrectos.$msg");location.href="../index.php?error=1" </script>';
    }
    $stmt->close();
  }
