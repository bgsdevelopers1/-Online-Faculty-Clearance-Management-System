<?php
require_once dirname(__DIR__) . '/connect.php';
require_once dirname(__DIR__) . '/addteacher.php';
require_once dirname(__DIR__) . '/session_admin.php';
require_once dirname(__DIR__) . '/includes/admin_list_page.php';

render_admin_faculty_list([
    'title' => 'List of All Cleared Faculty',
    'sql' => 'SELECT DISTINCT f.* FROM faculty f INNER JOIN cleared_teacher ct ON ct.id = f.id ORDER BY f.id DESC',
    'show_actions' => 'view_only',
]);
