<?php
include 'koneksi.php';

$name    = $_POST['name'];
$email   = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$query = "INSERT INTO contact (name, email, subject, message)
          VALUES ('$name', '$email', '$subject', '$message')";

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    echo "error";
}
?>
