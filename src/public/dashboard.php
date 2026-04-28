<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /public/index.php");
    exit;
}

$user = $_SESSION['user'];
?>

<?php include 'includes/header.php'; ?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand">TimeTable System</span>

        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <?= $user['name']; ?> (<?= $user['role']; ?>)
            </span>
            <button class="btn btn-light btn-sm" onclick="logout()">Logout</button>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-4">

    <div class="row">

        <!-- Profile Card -->
        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Profile</h5>
                            <!-- Profile Image -->
                            <img src="https://i.pravatar.cc/120"
                                class="rounded-circle mb-3"
                                alt="Profile"
                                width="120" height="120">
                    <p><strong>Name:</strong> <?= $user['name']; ?></p>
                    <p><strong>Email:</strong> <?= $user['email']; ?></p>
                    <p><strong>Role:</strong> <?= $user['role']; ?></p>
                </div>
            </div>
        </div>

        <!-- Dashboard Card -->
        <div class="col-md-8 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Dashboard</h5>
                    <p>Welcome to your dashboard.</p>

                    <?php if ($user['role'] == 'teacher'): ?>
                        <button class="btn btn-success">Manage Timetable</button>
                    <?php else: ?>
                        <?php if ($user['role'] == 'student'): ?>
                            <a href="timetable.php" class="btn btn-primary">
                                View Timetable
                            </a>
                            <a href="notice.php" class="btn btn-warning">
                            View Notices
                            </a>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        

    </div>

</div>

<?php include 'includes/footer.php'; ?>

<script>
function logout() {
    if (confirm("Do you want to logout?")) {
        fetch('/api/logout.php', {
            method: 'POST',
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                window.location = '/public/index.php';
            }
        });
    }
}
</script>