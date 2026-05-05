<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
session_destroy();
header('Location: ' . SITE_URL . '/trex/index.php');
exit;
