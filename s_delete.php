<?php
include ("s_connect.php");

$id = $_POST['id'];
$image = isset($_POST['image']) ? $_POST['image'] : ""; // use the key sent by AJAX

// Delete image if it exists
if($image != "" && file_exists("picture/".$image)){
    unlink("picture/".$image);
}

// Delete student from database
$delete = "DELETE FROM studentt WHERE id = $id";
$result = $connect->query($delete);

echo "Delete Successfully!!!";
?>
