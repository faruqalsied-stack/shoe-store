<?php require_once dirname(__DIR__).'/includes/functions.php';
unset($_SESSION['control_id'],$_SESSION['control_pending']); setcookie('control_remember','',time()-3600,'/'); redirect('login.php');
