<?php
require_once dirname(__DIR__) . '/connect.php';

logout_user();
header('Location: ../index.php');
exit;
