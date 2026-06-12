<?php
include 'database.php';
include 'settings_helper.php';

echo getSetting($conn, 'system_name');
?>