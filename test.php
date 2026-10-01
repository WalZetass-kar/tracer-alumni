<?php
echo "<h2>Project Path Test</h2>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Project root accessible: YES<br>";
echo "<br><strong>File checks:</strong><br>";
echo "- home.php exists: " . (file_exists(__DIR__ . '/home.php') ? 'YES' : 'NO') . "<br>";
echo "- login.php exists: " . (file_exists(__DIR__ . '/login.php') ? 'YES' : 'NO') . "<br>";
echo "- admin/index.php exists: " . (file_exists(__DIR__ . '/admin/index.php') ? 'YES' : 'NO') . "<br>";

echo "<br><strong>Links to test:</strong><br>";
echo '<a href="home.php">Home Page</a><br>';
echo '<a href="login.php">Alumni / Admin Login</a><br>';
echo '<a href="admin/index.php">Admin Dashboard</a><br>';
