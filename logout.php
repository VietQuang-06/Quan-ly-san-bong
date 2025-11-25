
/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

<?php
session_start();

// Xóa hết session
session_unset();
session_destroy();

// Chuyển hướng về trang chủ
header("Location: index.php");
exit;
