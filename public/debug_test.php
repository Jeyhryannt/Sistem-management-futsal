<?php
session_start();
require_once "../config/database.php";

echo "<h2>Debug System</h2>";

// 1. Test Database
echo "<h3>1. Database Connection:</h3>";
if ($conn) {
    echo "✅ Database connected<br>";
    
    // Test query
    $test = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
    if ($test) {
        $row = mysqli_fetch_assoc($test);
        echo "✅ Users table exists: {$row['total']} users<br>";
    } else {
        echo "❌ Users table error: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "❌ Database NOT connected<br>";
}

// 2. Test Session
echo "<h3>2. Session Test:</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session role: " . ($_SESSION['role'] ?? 'NOT SET') . "<br>";
echo "Session nama: " . ($_SESSION['nama'] ?? 'NOT SET') . "<br>";

// 3. Test POST Data
echo "<h3>3. POST Data Test:</h3>";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "POST Data received:<br>";
    print_r($_POST);
} else {
    echo "No POST data (GET request)<br>";
}

// 4. Test Controller
echo "<h3>4. Controller Test:</h3>";
$controller_path = "../app/controllers/PenjagaController.php";
if (file_exists($controller_path)) {
    echo "✅ PenjagaController.php exists<br>";
    
    // Check specific function
    $content = file_get_contents($controller_path);
    if (strpos($content, 'input_penyewaan') !== false) {
        echo "✅ 'input_penyewaan' function exists<br>";
    } else {
        echo "❌ 'input_penyewaan' function NOT found<br>";
    }
} else {
    echo "❌ PenjagaController.php NOT found<br>";
}

// 5. Test Form Action
echo "<h3>5. Form Action Test:</h3>";
echo "Current URL: " . $_SERVER['REQUEST_URI'] . "<br>";
?>
<hr>
<h3>Test Form:</h3>
<form action="debug_test.php" method="POST">
    <input type="text" name="test_field" value="test123">
    <button type="submit" name="test_submit">Test Submit</button>
</form>