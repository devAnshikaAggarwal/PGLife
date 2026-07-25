<?php
$conn = mysqli_connect("localhost", "your_db_username", "your_db_password", "your_db_name");


if (mysqli_connect_errno()) {
    // Throw error message based on ajax or not
    echo "Failed to connect to MySQL! Please contact the admin.";
    return;
}
