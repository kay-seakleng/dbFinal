<?php
include '../db.php';

$id = $_GET['id'];

$result = $conn->query("select * from employees where id = $id");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

     $imageName = $row['image'];

      // get new image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0 && !empty($_FILES['image']['name'])) {

        $imageName = time() . "_" . basename($_FILES['image']['name']);

        $target = __DIR__ . "/../uploads/" . $imageName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            die("Upload failed (check uploads folder permission)");
        }
    }
    

    $sql = "update employees set
        name = '$name',
        age = '$age',
        gender = '$gender',
        email = '$email',
        phone = '$phone',
        image = '$imageName'
        where id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: create.php");
        exit();
    } else {
        die("update error: " . $conn->error);
    }


}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
<div class="d-flex justify-content-center mt-4">

                <div class="card shadow p-4" style="width: 700px;">

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" class="form-control"  required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" value="<?= $row['age']?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select"  required>
                                <option value="">Select gender</option>
                                <option value="male"  <?= ($row['gender'] == 'male') ? 'selected' : '' ?>>Male</option>
                                <option value="female"  <?= ($row['gender'] == 'female') ? 'selected' : '' ?>>Female</option>
                                <option value="other"  <?= ($row['gender'] == 'other') ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?= $row['email']?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="<?= $row['phone']?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <img src="../uploads/<?= htmlspecialchars($row['image']) ?>"
                                    width="120"
                                    class="img-thumbnail mb-2">
                            <input type="file" name="image"  class="form-control" accept="image/*" >
                        </div>

                        <button type="submit" name="update" class="btn btn-primary w-100">
                            Edit Employee
                        </button>

                    </form>

                </div>
            </div>
</body>
</html>