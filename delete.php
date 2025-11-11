<?php
include 'db.php';

$id = $_GET['id'];

// Get the photo name
$sql = "SELECT photo FROM students WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Delete file if exists
if($row['photo'] && file_exists('uploads/' . $row['photo'])){
    unlink('uploads/' . $row['photo']);
}

// Delete record from DB
$deleteSql = "DELETE FROM students WHERE id=$id";
mysqli_query($conn, $deleteSql);

header('Location: index.php');
?>
