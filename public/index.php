<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
define('BASE_URL', '/mvc/public');

require_once '../core/App.php';
require_once '../core/Controller.php';
require_once '../core/Database.php'; 


$app = new App();
