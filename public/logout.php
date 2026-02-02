<?php
require_once '../config/config.php';
requireLogin();

session_unset();
session_destroy();

header("Location: " . BASE_URL . "login.php?logout=1");
exit();
