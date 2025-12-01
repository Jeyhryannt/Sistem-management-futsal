<?php
session_start();
echo "<h2>Session Test</h2>";

echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Test set session
$_SESSION['test_message'] = "Test message at " . date('H:i:s');
echo "Test session set!<br>";

echo '<a href="test_session2.php">Go to test page 2</a>';
?>