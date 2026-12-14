<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../classes/Article.php';
require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../classes/NewsStorage.php';
