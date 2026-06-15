<?php
include '../db.php';

$countResult = $conn->query("SELECT COUNT(*) AS total FROM employees");
$countRow = $countResult->fetch_assoc();
$totalEmployees = $countRow['total'];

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

<nav class="navbar navbar-secondary bg-secondary px-3">
    <a class="navbar-brand">Dashboard</a>

    <div>
        <span class="badge bg-success fs-6">
            Employees: <?= $totalEmployees ?>
        </span>
    </div>
</nav>

    <div class="admin-shell">

        <div class="sidebar-backdrop" data-sidebar-close></div>

        <!-- Sidebar -->
        <?php include '../sidebar.php'; ?>

        <div class="admin-main">

            <main class="dashboard-content">

                <div class="container-fluid py-4">

                    <div class="card shadow border-0">

                        <div
                            class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">
                                <i class="bi bi-people-fill"></i>
                                Employee Management
                            </h3>

                            <a href="create.php" class="btn btn-light">
                                <i class="bi bi-plus-circle"></i>
                                Add Employee
                            </a>
                        </div>

                        <div class="card-body">

                            <!-- Search -->
                            <form method="GET" class="mb-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search employee..."
                                        value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">

                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search"></i>
                                        Search
                                    </button>
                                </div>
                            </form>

                            <!-- Table -->
                            <div class="table-responsive">

                                <table class="table table-hover align-middle">

                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Photo</th>
                                            <th>Name</th>
                                            <th>Age</th>
                                            <th>Gender</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th width="180">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                                            $search = $conn->real_escape_string($_GET['search']);

                                            $sql = "SELECT * FROM employees
                                            WHERE name LIKE '%$search%'
                                            or email LIKE '%$search%'
                                            or phone LIKE '%$search%'
                                            ORDER BY id DESC";

                                        } else {
                                            $sql = "SELECT * FROM employees ORDER BY id DESC";
                                        }

                                        $result = $conn->query($sql);

                                        if ($result->num_rows > 0):

                                            while ($row = $result->fetch_assoc()):
                                                ?>

                                                <tr onclick="window.location='detail.php?id=<?= $row['id'] ?>'"
                                                    style="cursor:pointer;">

                                                    <td><?= $row['id'] ?></td>

                                                    <td>
                                                        <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" width="60"
                                                            height="60" class="rounded-circle border" style="object-fit:cover;">
                                                    </td>

                                                    <td class="fw-bold">
                                                        <?= htmlspecialchars($row['name']) ?>
                                                    </td>

                                                    <td><?= $row['age'] ?></td>

                                                    <td>
                                                        <span class="badge bg-info">
                                                            <?= ucfirst($row['gender']) ?>
                                                        </span>
                                                    </td>

                                                    <td><?= htmlspecialchars($row['email']) ?></td>

                                                    <td><?= htmlspecialchars($row['phone']) ?></td>

                                                    <td>

                                                        <a href="update.php?id=<?= $row['id'] ?>"
                                                            onclick="event.stopPropagation();" class="btn btn-warning btn-sm">
                                                            Edit
                                                        </a>

                                                        <a href="delete.php?id=<?= $row['id'] ?>"
                                                            onclick="event.stopPropagation(); return confirm('Delete this employee?');"
                                                            class="btn btn-danger btn-sm">
                                                            Delete
                                                        </a>

                                                    </td>

                                                </tr>

                                                <?php
                                            endwhile;
                                        else:
                                            ?>

                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    No employee found.
                                                </td>
                                            </tr>

                                        <?php endif; ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>

</body>

</html>