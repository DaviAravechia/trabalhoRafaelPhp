<?php
setcookie("usuario_logado", "", time() - 3600, "/");
header("Location: login.html");
exit;
?>