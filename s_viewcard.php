<?php 
include("s_connect.php");

// Get student ID from URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch student
$result = $connect->query("SELECT * FROM studentt WHERE id=$id");
$student = $result->fetch_assoc();

// Redirect back if not found
if(!$student){
    echo "<p>Student not found! <a href='s_form.php'>Go back</a></p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Student</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
    padding: 40px;
}

.sheet {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    width: 600px;
}

.sheet-header {
    display: flex;
    align-items: center;
    border-bottom: 2px solid #eee;
    padding-bottom: 20px;
    margin-bottom: 20px;
}

.sheet-header img {
    width: 100px;
    height: 100px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #ccc;
    margin-right: 20px;
}

.sheet-header h2 {
    margin: 0;
    color: #2e7d32;
}

.sheet-content table {
    width: 100%;
    border-collapse: collapse;
}

.sheet-content th, .sheet-content td {
    text-align: left;
    padding: 10px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

.sheet-content th {
    width: 150px;
    color: #333;
    font-weight: bold;
}

.back-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 8px 16px;
    background: #4CAF50;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    transition: 0.3s;
}

.back-btn:hover {
    background: #388e3c;
}
</style>
</head>
<body>

<div class="sheet">
    <div class="sheet-header">
        <img src="picture/<?= $student['s_profile'] ?>" alt="Profile">
        <h2><?= $student['s_name'] ?></h2>
    </div>

    <div class="sheet-content">
        <table>
            <tr>
                <th>Gender:</th>
                <td><?= $student['s_gender'] ?></td>
            </tr>
            <tr>
                <th>Email:</th>
                <td><?= $student['s_email'] ?></td>
            </tr>
            <tr>
                <th>Phone:</th>
                <td><?= $student['s_phone'] ?></td>
            </tr>
        </table>
    </div>

    <a href="s_form.php" class="back-btn">Back</a>
</div>

</body>
</html>
