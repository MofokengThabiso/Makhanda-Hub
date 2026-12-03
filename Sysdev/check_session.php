<?php
session_start();
if (isset($_SESSION['username'])) {
    echo "logged_in";
} else {
    echo "logged_out";
}
?>