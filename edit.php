<?php
include 'db.php';
$id=$_GET['id'];
$sql="SELECT * FROM students WHERE id=$id";
$result=mysqli_query($conn,$sql);
$student=mysqli_fetch_assoc($result);

if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $age=$_POST['age'];
    $major=$_POST['major'];
    $photo=$student['photo'];
    $uploadDir='uploads/';
    if(!is_dir($uploadDir)){ mkdir($uploadDir,0777,true); }

    if(!empty($_FILES['photo']['name'])){
        if($student['photo'] && file_exists($uploadDir.$student['photo'])){ unlink($uploadDir.$student['photo']); }
        $photo=$_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'],$uploadDir.$photo);
    }

    $updateSql="UPDATE students SET name='$name', age='$age', major='$major', photo='$photo' WHERE id=$id";
    if(mysqli_query($conn,$updateSql)){ header('Location: index.php'); exit; }
    else{ echo '<div class="alert alert-danger mt-3">DB Error: '.mysqli_error($conn).'</div>'; }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{ background-color:#f0f2f5; }
    .card{ border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
    .btn:hover{ opacity:0.9; transition:0.3s; }
    img.img-thumbnail{ border-radius:50%; border:2px solid #ddd; }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="card p-4">
    <h2 class="mb-4 text-center">Edit Student</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="<?php echo $student['name']; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Age</label>
        <input type="number" name="age" value="<?php echo $student['age']; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Major</label>
        <input type="text" name="major" value="<?php echo $student['major']; ?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Photo</label>
        <input type="file" name="photo" class="form-control">
        <?php if($student['photo']){ ?>
            <img src="uploads/<?php echo $student['photo']; ?>" width="80" class="img-thumbnail mt-2">
        <?php } ?>
      </div>
      <button type="submit" name="submit" class="btn btn-warning">Update</button>
      <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</div>
</body>
</html>
