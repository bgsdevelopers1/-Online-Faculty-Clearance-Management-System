<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/addteacher.php';
require_once dirname(__DIR__) . '/session_admin.php';
require_once dirname(__DIR__) . '/includes/admin_list_page.php';

render_admin_faculty_list([
    'title' => 'List of All Inactive Faculty',
    'sql' => 'SELECT * FROM faculty WHERE status = 1 ORDER BY id DESC',
    'show_actions' => 'inactive',
]);
