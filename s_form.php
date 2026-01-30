<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Form</title>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    body {
        font-family: Arial, sans-serif;
        background:#f4f6f9;
        display:flex;
        justify-content:center;
        align-items:flex-start;
        min-height:100vh;
        padding:40px 0;
    }

    .card {
        background:#fff;
        width:100%;
        max-width:900px;
        padding:25px;
        border-radius:10px;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }

    .card h2 {
        text-align:center;
        margin-bottom:20px;
        color:#333;
    }

    .form-group {
        margin-bottom:15px;
    }

    .form-group label {
        display:block;
        margin-bottom:5px;
        color:#555;
        font-size:14px;
    }

    .form-group input {
        width:100%;
        padding:10px;
        border:1px solid #ccc;
        border-radius:6px;
        outline:none;
        font-size:14px;
    }

    .form-group input:focus {
        border-color:#4CAF50;
    }

    button {
        width:100%;
        padding:12px;
        background:#4CAF50;
        color:#fff;
        border:none;
        border-radius:6px;
        font-size:16px;
        cursor:pointer;
    }

    button:hover {
        background:#43a047;
    }

    /* Table Styling */
    table {
        width:100%;
        border-collapse:collapse;
        margin-top:30px;
        box-shadow:0 4px 8px rgba(0,0,0,0.05);
        border-radius:8px;
        overflow:hidden;
    }

    th, td {
        padding:12px 15px;
        text-align:center;
        border-bottom:1px solid #ddd;
    }

    th {
        background:#007BFF;
        color:#fff;
        text-transform:uppercase;
        font-size:14px;
    }

    tr:nth-child(even) {
        background:#f9f9f9;
    }

    tr:hover {
        background:#eef7ff;
    }

    .delete-btn, .edit-btn {
        padding:6px 12px;
        border:none;
        border-radius:4px;
        cursor:pointer;
        font-size:13px;
        margin-right:5px;
    }

    .delete-btn {
        background:#dc3545;
        color:#fff;
    }

    .delete-btn:hover {
        background:#c82333;
    }

    .edit-btn {
        background:#ffc107;
        color:#fff;
    }

    .edit-btn:hover {
        background:#e0a800;
    }

    table img {
        border-radius:6px;
        border:1px solid #ddd;
        width:50px;
    }

    th:last-child, td:last-child {
        width:150px;
    }
</style>
</head>
<body>

<div class="card">
    <h2>Add Student</h2>

    <form id="formStudents" enctype="multipart/form-data">
        <input type="hidden" name="id" id="id">

        <div class="form-group">
            <label>Student Name</label>
            <input type="text" name="name" id="name" placeholder="Enter full name" required>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <input type="text" name="gender" id="gender" placeholder="Male / Female" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="email" placeholder="example@email.com" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" id="phone" placeholder="012 345 678" required>
        </div>

        <div class="form-group">
            <label>Profile Image</label>
            <input type="file" name="image" id="image">
            <img id="preview" width="100" style="display:none;">
        </div>

        <button type="submit">Submit</button>
    </form>

    <h2 style="margin-top:30px;">Students Informations</h2>
    <div id="display"></div>
</div>

<script>
$(document).ready(function () {
    
    function display(){
        $.ajax({
            url: 's_fetch.php',
            success:function(data){
                $('#display').html(data);
            }
        })
    }
    display();

    // Image Preview
    $('#image').on('change', function(){
        const preview = $('#preview');
        const file = this.files[0];

        if(file){
            preview.attr('src', URL.createObjectURL(file)).show();
        } else {
            preview.hide();
        }
    });

    // Insert / Update Student
    $('#formStudents').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: 's_insert.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success:function(res){
                Swal.fire('Success', res, 'success').then(()=>{
                    display();
                    $('#formStudents')[0].reset();
                    $('#preview').hide();
                });
            }
        });
    });

    // Edit Student
    $(document).on('click', '.edit-btn', function(){
        $('#id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#gender').val($(this).data('gender'));
        $('#email').val($(this).data('email'));
        $('#phone').val($(this).data('phone'));
        
        let imgPath = $(this).data('profile');
        if(imgPath) $('#preview').attr('src', imgPath).show();
        else $('#preview').hide();
    });

    // Delete Student
    $(document).on('click', '.delete-btn', function(){
        let id = $(this).data('id');
        let image = $(this).data('profile');

        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the student!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result)=>{
            if(result.isConfirmed){
                $.post('s_delete.php', {id:id, image:image}, function(res){
                    Swal.fire('Deleted!', res, 'success').then(display);
                });
            }
        });
    });

    // View student card
$(document).on('click', '.view-btn', function(){
    let id = $(this).data('id');

    $.ajax({
        url: 's_viewcard.php',
        type: 'POST',
        data: { id: id },
        success: function(data){
            // Show card in SweetAlert2 modal
            Swal.fire({
                html: data,
                showCloseButton: true,
                showConfirmButton: false,
                width: 350,
                padding: '1em'
            });
        }
    });
});


});
</script>

</body>
</html>
