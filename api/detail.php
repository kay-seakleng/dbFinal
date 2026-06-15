<?php
include '../db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM employees WHERE id = $id";
$result = $conn->query($sql);

$row = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</head>

<body style="
    min-height: 100vh;
    background: linear-gradient(135deg, #e0eafc, #cfdef3);
    position: relative;
">

    <!-- Close Button -->
    <a href="read.php" class="btn-close position-absolute top-0 end-0 m-3"></a>

    <div class="container vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow-lg border-0 overflow-hidden" style="width: 22rem; border-radius: 15px;">

            <!-- Image -->
            <img src="../uploads/<?= $row['image'] ?>" class="card-img-top" style="height: 220px;
            width: 100%;
            object-fit: contain;
            background: #f8f9fa;
            padding: 10px;" alt="Employee">

            <div class="card-body text-center p-4">

                <h4 class="fw-bold mb-3 text-primary">
                    <?= htmlspecialchars($row['name']) ?>
                </h4>

                <div class="text-start">

                    <p class="mb-2">
                        <i class="bi bi-person-badge"></i>
                        <strong>ID:</strong> <?= $row['id'] ?>
                    </p>

                    <p class="mb-2">
                        <i class="bi bi-cake2"></i>
                        <strong>Age:</strong> <?= $row['age'] ?>
                    </p>

                    <p class="mb-2">
                        <i class="bi bi-gender-ambiguous"></i>
                        <strong>Gender:</strong> <?= ucfirst($row['gender']) ?>
                    </p>

                    <p class="mb-2">
                        <i class="bi bi-envelope"></i>
                        <strong>Email:</strong><br>
                        <?= htmlspecialchars($row['email']) ?>
                    </p>

                    <p class="mb-3">
                        <i class="bi bi-telephone"></i>
                        <strong>Phone:</strong>
                        <?= htmlspecialchars($row['phone']) ?>
                    </p>

                </div>

                <a href="read.php" class="btn btn-primary w-100 mt-2">
                    Back to List
                </a>

            </div>
        </div>

    </div>

</body>

</body>

</html>