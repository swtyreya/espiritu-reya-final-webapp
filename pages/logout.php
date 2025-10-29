<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /iLoveVet/pages/login.php');
exit;
