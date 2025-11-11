<?php
include 'db.php';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $major = $_POST['major'];
    $photo = $_FILES['photo']['name'];

    $uploadDir = 'uploads/';
    if(!is_dir($uploadDir)){ mkdir($uploadDir, 0777, true); }
    $target = $uploadDir . basename($photo);

    if(move_uploaded_file($_FILES['photo']['tmp_name'], $target)){
        $sql = "INSERT INTO students (name, age, major, photo) VALUES ('$name','$age','$major','$photo')";
        if(mysqli_query($conn, $sql)){ header('Location: index.php'); exit; }
        else{ echo '<div class="alert alert-danger mt-3">DB Error: '.mysqli_error($conn).'</div>'; }
    } else { echo '<div class="alert alert-danger mt-3">File upload failed!</div>'; }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{ background-color:#f0f2f5; }
    .card{ border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
    .btn:hover{ opacity:0.9; transition:0.3s; }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="card p-4">
    <h2 class="mb-4 text-center">Add New Student</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Age</label>
        <input type="number" name="age" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Major</label>
        <input type="text" name="major" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Photo</label>
        <input type="file" name="photo" class="form-control" required>
      </div>
      <button type="submit" name="submit" class="btn btn-success">Save</button>
      <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</div>
</body>
</html>
