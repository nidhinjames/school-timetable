<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">

    <h3 class="text-center mb-4">📚 School Timetable</h3>

    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back</a>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Day / Period</th>
                    <th>1</th>
                    <th>2</th>
                    <th>3</th>
                    <th>4</th>
                    <th>5</th>
                    <th>6</th>
                    <th>7</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <th class="bg-warning">Monday</th>
                    <td class="bg-primary text-white">Math</td>
                    <td class="bg-success text-white">English</td>
                    <td class="bg-info text-white">Science</td>
                    <td class="bg-danger text-white">History</td>
                    <td class="bg-secondary text-white">Computer</td>
                    <td class="bg-warning">Sports</td>
                    <td class="bg-dark text-white">GK</td>
                </tr>

                <tr>
                    <th class="bg-success text-white">Tuesday</th>
                    <td class="bg-info text-white">Physics</td>
                    <td class="bg-warning">Math</td>
                    <td class="bg-primary text-white">English</td>
                    <td class="bg-danger text-white">Biology</td>
                    <td class="bg-secondary text-white">Chemistry</td>
                    <td class="bg-success text-white">Sports</td>
                    <td class="bg-dark text-white">GK</td>
                </tr>

                <tr>
                    <th class="bg-info text-white">Wednesday</th>
                    <td class="bg-primary text-white">Math</td>
                    <td class="bg-success text-white">English</td>
                    <td class="bg-warning">Science</td>
                    <td class="bg-danger text-white">History</td>
                    <td class="bg-secondary text-white">Computer</td>
                    <td class="bg-info text-white">Drawing</td>
                    <td class="bg-dark text-white">GK</td>
                </tr>

                <tr>
                    <th class="bg-danger text-white">Thursday</th>
                    <td class="bg-warning">Math</td>
                    <td class="bg-primary text-white">English</td>
                    <td class="bg-success text-white">Physics</td>
                    <td class="bg-info text-white">Chemistry</td>
                    <td class="bg-secondary text-white">Biology</td>
                    <td class="bg-danger text-white">Sports</td>
                    <td class="bg-dark text-white">GK</td>
                </tr>

                <tr>
                    <th class="bg-primary text-white">Friday</th>
                    <td class="bg-success text-white">Math</td>
                    <td class="bg-warning">English</td>
                    <td class="bg-info text-white">Science</td>
                    <td class="bg-danger text-white">History</td>
                    <td class="bg-secondary text-white">Computer</td>
                    <td class="bg-primary text-white">Music</td>
                    <td class="bg-dark text-white">GK</td>
                </tr>

            </tbody>

        </table>
    </div>

</div>

<?php include 'includes/footer.php'; ?>