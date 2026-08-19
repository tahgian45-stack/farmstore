<?php
if(session_status()===PHP_SESSION_NONE)session_start();
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function login_required(){if(empty($_SESSION['user_id'])){header('Location: login.php');exit;}}
function role_required($r){login_required();if(($_SESSION['role']??'')!==$r){header('Location: dashboard.php');exit;}}
function notify($pdo,$uid,$title,$message,$type='info'){$s=$pdo->prepare('INSERT INTO notifications(user_id,title,message,type) VALUES(?,?,?,?)');$s->execute([$uid,$title,$message,$type]);}
?>
