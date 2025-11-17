<?php
// Simple test file to check if PHP is working
echo "PHP is working!";
echo "<br>Current directory: " . __DIR__;
echo "<br>Files in directory: " . implode(', ', scandir('.'));
?>