<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<style>
.sticky-note {
    padding: 20px;
    border-radius: 10px;
    min-height: 150px;
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    transform: rotate(-2deg);
    transition: 0.2s;
}

.sticky-note:hover {
    transform: rotate(0deg) scale(1.05);
}

/* Different colors */
.note-yellow { background: #fff9a6; }
.note-pink   { background: #ffd6e0; }
.note-blue   { background: #d6f0ff; }
.note-green  { background: #d6ffd6; }

.sticky-note {
    padding: 20px;
    border-radius: 10px;
    min-height: 150px;
    box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    transform: rotate(-2deg);
    transition: 0.2s;

    /* Handwritten style */
    font-family: 'Patrick Hand', cursive;
    font-size: 18px;
    font-style: italic;
}


</style>

<div class="container mt-4">

    <h3 class="text-center mb-4">📢 Notice Board</h3>

    <a href="dashboard.php" class="btn btn-secondary mb-4">← Back</a>

    <div class="row g-4">

        <!-- Notice 1 -->
        <div class="col-md-4">
            <div class="sticky-note note-yellow">
                <h5>Holiday</h5>
                <p>School will be closed on Friday.</p>
            </div>
        </div>

        <!-- Notice 2 -->
        <div class="col-md-4">
            <div class="sticky-note note-pink">
                <h5>Exam</h5>
                <p>Mid-term exams start next Monday.</p>
            </div>
        </div>

        <!-- Notice 3 -->
        <div class="col-md-4">
            <div class="sticky-note note-blue">
                <h5>Meeting</h5>
                <p>Parent-teacher meeting on Saturday.</p>
            </div>
        </div>

        <!-- Notice 4 -->
        <div class="col-md-4">
            <div class="sticky-note note-green">
                <h5>Sports Day</h5>
                <p>Annual sports event next week.</p>
            </div>
        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>