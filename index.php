<?php
include 'db.php';

// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Count total records
$countSql = "SELECT COUNT(*) AS total FROM students WHERE name LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$total = $countRow['total'];
$pages = ceil($total / $limit);

// Fetch records
$sql = "SELECT * FROM students WHERE name LIKE '%$search%' LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f0f2f5; }
    .card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .btn:hover { opacity: 0.9; transition: 0.3s; }
    img.img-thumbnail { border-radius: 50%; border: 2px solid #ddd; }
    table tbody tr:hover { background-color: #f1f7ff; }
    .table thead { background-color: #1a73e8; color: white; }
    .pagination .page-link { border-radius: 50%; margin: 0 2px; }
    .pagination .active .page-link { background-color: #0dcaf0; color: white; border-color: #0dcaf0; }
    @media(max-width: 767px){ .table-responsive { overflow-x: auto; } }
  </style>
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <h2 class="mb-4 text-center">Student List</h2>

        <form class="d-flex mb-3 justify-content-between" method="GET">
            <input class="form-control me-2" type="text" name="search" placeholder="Search by name..." value="<?php echo $search; ?>">
            <button class="btn btn-primary">Search</button>
            <a href="add.php" class="btn btn-success ms-2">+ Add Student</a>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Major</th>
                        <th>Photo</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $no = ($page - 1) * $limit + 1; // mulai nomor urut
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td> <!-- nomor urut -->
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['age']; ?></td>
                        <td><?php echo $row['major']; ?></td>
                        <td>
                            <?php if($row['photo']){ ?>
                                <img src="uploads/<?php echo $row['photo']; ?>" width="60" class="img-thumbnail">
                            <?php } ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <nav class="mt-3 d-flex justify-content-center">
            <ul class="pagination">
                <?php for($i=1;$i<=$pages;$i++){ ?>
                    <li class="page-item <?php if($i==$page) echo 'active'; ?>">
                        <a class="page-link <?php if($i==$page) echo 'bg-info text-white'; ?>" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                    </li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</div>
</body>
</html>
