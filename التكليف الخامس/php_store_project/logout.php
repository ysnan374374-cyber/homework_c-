<?php
require_once 'config/helpers.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
