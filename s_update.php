<?php
include("s_connect.php");

$id     = $_POST['id'];
$name   = $_POST['name'];
$gender = $_POST['gender'];
$email  = $_POST['email'];
$phone  = $_POST['phone'];

// image upload
$profile = "";
if (!empty($_FILES['image']['name'])) {

    // get old image
    $old = $connect->query("SELECT s_profile FROM studentt WHERE id='$id'");
    $row = $old->fetch_assoc();

    // delete old image
    if (!empty($row['s_profile']) && file_exists("picture/" . $row['s_profile'])) {
        unlink("picture/" . $row['s_profile']);
    }

    // upload new image
    $profile = $_FILES['image']['name'];
    $tmp     = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "picture/" . $profile);

    // update with image
    $sql = "UPDATE studentt SET
                s_name='$name',
                s_gender='$gender',
                s_email='$email',
                s_phone='$phone',
                s_profile='$profile'
            WHERE id='$id'";

} else {
    // update without image
    $sql = "UPDATE studentt SET
                s_name='$name',
                s_gender='$gender',
                s_email='$email',
                s_phone='$phone'
            WHERE id='$id'";
}

if ($connect->query($sql)) {
    echo "Student updated successfully!";
} else {
    echo "Error: " . $connect->error;
}
?>
