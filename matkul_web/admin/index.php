<?php
require '../config/db.php';
?>
<p><a href="?page=dashboard">Dashboard</a> | 
   <a href="?page=admin">Kelola Admin</a> | 
   <a href="?page=logout">Logout</a>
</p>
<hr>
<?php
    // Ambil parameter 'page' dari URL
    $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
    // Routing berdasarkan nilai 'page'
    switch ($page) {
        default:
            include "page/dashboard.php";
            break;
        case "admin":
            include "page/admin/read.php";
            break;
        case "logout":
            include "auth/logout.php";
            break;
    }
?>