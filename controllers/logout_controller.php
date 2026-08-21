<?php
/**
 * Cierra la sesión del usuario y redirige al login
 */
require_once __DIR__ . '/../classes/Auth.php';

Auth::logout();
header('Location: index.php?page=login');
exit;