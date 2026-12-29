<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/addteacher.php';
require_once dirname(__DIR__) . '/session_admin.php';
require_once dirname(__DIR__) . '/includes/admin_list_page.php';

render_admin_faculty_list([
    'title' => "Master's List",
    'sql' => 'SELECT * FROM faculty WHERE status = 0 ORDER BY id DESC',
    'show_course' => true,
    'show_add_admin' => true,
    'show_actions' => 'active',
]);
