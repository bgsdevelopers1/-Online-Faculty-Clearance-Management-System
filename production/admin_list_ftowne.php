<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/addteacher.php';
require_once dirname(__DIR__) . '/session_admin.php';
require_once dirname(__DIR__) . '/includes/admin_list_page.php';

render_admin_faculty_list([
    'title' => 'Fortune Towne Campus',
    'sql' => 'SELECT * FROM faculty WHERE Campus = ? AND status = 0 ORDER BY id DESC',
    'params' => ['Fortune Towne'],
    'show_actions' => 'active',
]);
