<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Diagnostic Admin</h1>";
echo "<pre>";

// Test 1: Session
echo "1. Session Status: ";
if(session_status() === PHP_SESSION_NONE){
    session_start();
    echo "✓ Started\n";
} else {
    echo "✓ Already active\n";
}

// Test 2: Auth file
echo "\n2. Auth File: ";
if(file_exists(__DIR__.'/includes/auth.php')){
    echo "✓ Exists\n";
    include __DIR__.'/includes/auth.php';
    echo "✓ Included\n";
} else {
    echo "✗ NOT FOUND\n";
}

// Test 3: Header file
echo "\n3. Header File: ";
if(file_exists(__DIR__.'/includes/header.php')){
    echo "✓ Exists\n";
} else {
    echo "✗ NOT FOUND\n";
}

// Test 4: DB Connection
echo "\n4. DB Connection: ";
if(file_exists(__DIR__.'/../../config/db.php')){
    echo "✓ DB file exists\n";
    try {
        require '../../config/db.php';
        $db = DB::connect();
        echo "✓ Connected to DB\n";
    } catch(Exception $e){
        echo "✗ DB Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ DB file NOT FOUND\n";
}

// Test 5: Admin check
echo "\n5. Admin Check: ";
if(isset($_SESSION['user'])){
    echo "✓ User logged in: " . $_SESSION['user']['email'] . "\n";
    echo "   Role: " . $_SESSION['user']['role'] . "\n";
    echo "   Is Admin: " . (is_admin() ? "YES" : "NO") . "\n";
} else {
    echo "✗ NO USER IN SESSION\n";
}

echo "\n</pre>";
echo "<hr>";
echo "<p><a href='index.php'>Back to Admin</a> | <a href='../index.php'>Back to Site</a> | <a href='../login.php'>Login</a></p>";
?>