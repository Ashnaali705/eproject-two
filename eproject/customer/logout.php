<?php
session_start();
session_destroy();
session_unset(); // Clear session variables
echo "You have been logged out.";
?>
