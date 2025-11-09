<?php
$con = mysqli_connect("localhost", "root", "", "warungcantik");

if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL" . mysql_affected_error();
    exit();
}
?>