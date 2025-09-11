<?php
// Enable full error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Debug Information</h1>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Looking for autoload at: " . __DIR__ . "/../autoload.php</p>";

// Check if autoload exists
if (file_exists(__DIR__ . '/../autoload.php')) {
    echo "<p style='color: green;'>✓ autoload.php found</p>";
    
    // Try to include it
    try {
        require_once __DIR__ . '/../autoload.php';
        echo "<p style='color: green;'>✓ autoload.php loaded successfully</p>";
        
        // Check if classes directory exists
        $classesDir = __DIR__ . "/../classes/";
        if (is_dir($classesDir)) {
            echo "<p style='color: green;'>✓ Classes directory found at: " . $classesDir . "</p>";
            
            // List files in classes directory
            $files = scandir($classesDir);
            echo "<p>Files in classes directory:</p><ul>";
            foreach ($files as $file) {
                if ($file != '.' && $file != '..') {
                    echo "<li>" . $file . "</li>";
                }
            }
            echo "</ul>";
            
            // Check specifically for forms.php
            if (file_exists($classesDir . 'forms.php')) {
                echo "<p style='color: green;'>✓ forms.php found</p>";
                
                // Try to create Forms class
                try {
                    $forms = new Forms();
                    echo "<p style='color: green;'>✓ Forms class instantiated successfully</p>";
                    echo "<p>Now trying to call signUp() method...</p>";
                    $forms->signUp();
                } catch (Exception $e) {
                    echo "<p style='color: red;'>✗ Error creating Forms class: " . $e->getMessage() . "</p>";
                }
            } else {
                echo "<p style='color: red;'>✗ forms.php not found in classes directory</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ Classes directory not found</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Error loading autoload.php: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ autoload.php not found</p>";
}
?>