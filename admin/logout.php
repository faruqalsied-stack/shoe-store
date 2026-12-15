<?php require_once dirname(__DIR__).'/includes/functions.php';
unset($_SESSION['admin_id']); setcookie('admin_remember','',time()-3600,'/'); redirect('login.php');
