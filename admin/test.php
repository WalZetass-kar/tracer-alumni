<?php
echo "Admin folder is accessible!";
echo "<br>Current directory: " . __DIR__;
echo "<br>Unified login page exists: " . (file_exists(dirname(__DIR__) . '/login.php') ? 'YES' : 'NO');
