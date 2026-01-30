<!-- s_insert.php -->
<?php
include "s_connect.php";

$id      = isset($_POST['id']) ? $_POST['id'] : "";
$name    = $_POST['name'];
$gender  = $_POST['gender'];
$email   = $_POST['email'];
$phone   = $_POST['phone'];

// image upload
$profile = "";
if (!empty($_FILES['image']['name'])) {
    $profile = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $path = "picture/" . $profile;
    move_uploaded_file($tmp_name, $path);
}

if ($id == "") {
    // INSERT student
    $sql = "INSERT INTO studentt 
            (s_name, s_gender, s_email, s_phone, s_profile)
            VALUES 
            ('$name', '$gender', '$email', '$phone', '$profile')";

    if ($connect->query($sql)) {
        echo "Student added successfully!";
    } else {
        echo "Error: " . $connect->error;
    }

} else {
    // UPDATE student
    if ($profile != "") {
        $update = "UPDATE studentt SET
                    s_name='$name',
                    s_gender='$gender',
                    s_email='$email',
                    s_phone='$phone',
                    s_profile='$profile'
                   WHERE id='$id'";
    } else {
        $update = "UPDATE studentt SET
                    s_name='$name',
                    s_gender='$gender',
                    s_email='$email',
                    s_phone='$phone'
                   WHERE id='$id'";
    }

    if ($connect->query($update)) {
        echo "Student updated successfully!";
    } else {
        echo "Error: " . $connect->error;
    }
}
?>
