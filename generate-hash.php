<?php
// Generate password hashes
echo "Teacher password hash: " . password_hash('admin123', PASSWORD_DEFAULT) . "<br>";
echo "Student password hash: " . password_hash('student123', PASSWORD_DEFAULT) . "<br>";
?>