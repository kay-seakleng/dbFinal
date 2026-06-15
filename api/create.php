<?php
session_start();

include '../db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['save'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Check image upload
    if (!isset($_FILES["image"]) || $_FILES['image']['error'] !== 0) {
        die("Please select an image");
    }

    // Upload folder
    $uploadDir = __DIR__ . "/../uploads/";

    // Create folder if not exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Unique image name
    $imageName = time() . "_" . uniqid() . "_" . basename($_FILES['image']['name']);

    $target = $uploadDir . $imageName;

    // Move file
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        die("Upload failed (check permission or path)");
    }

    // Insert into database
    $sql = "INSERT INTO employees (name, age, gender, email, phone, image)
            VALUES ('$name', '$age', '$gender', '$email', '$phone', '$imageName')";

    if ($conn->query($sql)) {

        $_SESSION['success'] = "Employee added successfully!";
        header("Location: create.php");
        exit();

    } else {
        die("Insert Error: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="admin-shell">
        <div class="sidebar-backdrop" data-sidebar-close></div>

        <!-- Sidebar -->
        <?php include '../sidebar.php'; ?>

        <div class="admin-main">

            <main class="dashboard-content">

                <center class="mt-3">
                    <h1>ADD Employee</h1>
                </center>

                <!-- SUCCESS MESSAGE -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success text-center mt-3" id="msg">
                        <?php
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-center mt-4">

                    <div class="card shadow p-4" style="width: 700px;">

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
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Select gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>

                            <button type="submit" name="save" class="btn btn-primary w-100">
                                Add Employee
                            </button>

                        </form>

                    </div>

                </div>






                

                <!-- TABLE -->
                <table class="table mt-4">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>age</th>
                            <th>gender</th>
                            <th>email</th>
                            <th>phone</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php

                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                            $search = $conn->real_escape_string($_GET['search']);

                            $sql = "SELECT * FROM employees 
                            WHERE name LIKE '%$search%' 
                            ORDER BY id DESC";
                        } else {
                            $sql = "SELECT * FROM employees ORDER BY id DESC";
                        }

                        $result = $conn->query($sql);

                        while ($row = $result->fetch_assoc()) {
                            ?>

                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>

                                <td>
                                    <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" width="80" height="80"
                                        style="object-fit:cover;">
                                </td>

                                <td><?= $row['age'] ?></td>
                                <td><?= $row['gender'] ?></td>
                                <td><?= $row['email'] ?></td>
                                <td><?= $row['phone'] ?></td>

                                <td>
                                    <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this employee?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>








            </main>

        </div>
    </div>

    <!-- AUTO DISAPPEAR MESSAGE SCRIPT -->
    <script>
        setTimeout(() => {
            let msg = document.getElementById("msg");
            if (msg) {
                msg.style.transition = "0.5s";
                msg.style.opacity = "0";

                setTimeout(() => msg.remove(), 500);
            }
        }, 2000);
    </script>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>

</body>

</html>