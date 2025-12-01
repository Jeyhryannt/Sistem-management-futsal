<?php
session_start();
echo "<h2>Session Test Page 2</h2>";

echo "Session ID: " . session_id() . "<br>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['test_message'])) {
    echo "<div style='background:green;color:white;padding:10px;'>";
    echo "✅ Session works! Message: " . $_SESSION['test_message'];
    echo "</div>";
    unset($_SESSION['test_message']);
} else {
    echo "<div style='background:red;color:white;padding:10px;'>";
    echo "❌ Session NOT working!";
    echo "</div>";
}
?>