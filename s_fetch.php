<?php
include ("s_connect.php");
$data = $connect->query("SELECT * FROM studentt");
?>

<style>
.student-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    border-radius: 8px;
    overflow: hidden;
}

.student-table th, .student-table td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.student-table th {
    background: #007BFF;
    color: #fff;
    text-transform: uppercase;
    font-size: 14px;
}
.student-table th, .student-table td {
    width: 14%;
}


.student-table tr:nth-child(even) {
    background: #f9f9f9;
}

.student-table tr:hover {
    background: #eef7ff;
}

.student-table img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid #ccc;
}


.action-buttons {
    display: flex;
    justify-content: center;
    gap: 5px; 
}

.edit-btn, .delete-btn {
    padding: 6px 12px;
    font-size: 13px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.edit-btn {
    background: #ffc107;
    color: #fff;
}

.edit-btn:hover {
    background: #e0a800;
}

.delete-btn {
    background: #dc3545;
    color: #fff;
}

.delete-btn:hover {
    background: #c82333;
}
.view-btn {
    padding: 6px 12px;
    font-size: 13px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    background: #28a745; 
    color: #fff;
    transition: 0.3s;
}

.view-btn:hover {
    background: #218838;
}
.edit-btn, .delete-btn, .view-btn {
    width: 70px; 
    text-align: center;
}



</style>

<table class="student-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Profile</th>
        <th>Action</th>
    </tr>

<?php if($data->num_rows > 0): ?>
    <?php while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['s_name'] ?></td>
            <td><?= $row['s_gender'] ?></td>
            <td><?= $row['s_email'] ?></td>
            <td><?= $row['s_phone'] ?></td>
            <td>
                <?php if($row['s_profile']): ?>
                    <img src="picture/<?= $row['s_profile'] ?>" alt="Profile">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td>
    <div class="action-buttons">
        <button class="edit-btn"
            data-id="<?= $row['id'] ?>"
            data-name="<?= $row['s_name'] ?>"
            data-gender="<?= $row['s_gender'] ?>"
            data-email="<?= $row['s_email'] ?>"
            data-phone="<?= $row['s_phone'] ?>"
            data-profile="picture/<?= $row['s_profile'] ?>"
        >Edit</button>

        <button class="delete-btn"
            data-id="<?= $row['id'] ?>"
            data-profile="<?= $row['s_profile'] ?>"
        >Delete</button>

        <button class="view-btn"
            onclick="window.location='s_viewcard.php?id=<?= $row['id'] ?>'">
            View
        </button>
    </div>
</td>

        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="7">No students found.</td>
    </tr>
<?php endif; ?>
</table>
