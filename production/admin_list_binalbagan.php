<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/addteacher.php';
require_once dirname(__DIR__) . '/session_admin.php';
require_once dirname(__DIR__) . '/includes/admin_list_page.php';

render_admin_faculty_list([
    'title' => 'Binalbagan Campus',
    'sql' => 'SELECT * FROM faculty WHERE Campus = ? AND status = 0 ORDER BY id DESC',
    'params' => ['Binalbagan'],
    'show_actions' => 'active',
]);
