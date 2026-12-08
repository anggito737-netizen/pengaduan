<?php require 'inc/config.php';
if(!empty($_SESSION['u']))logit('Logout');
$_SESSION=[];session_destroy();go(BASE.'/login.php');
