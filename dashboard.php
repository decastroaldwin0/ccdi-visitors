<?php
$title = 'Dashboard';

require_once __DIR__ . '/function/connectdb.php';
$conn = Connect();

// Default date is today
$today = date('Y-m-d');
$selectedDate = isset($_GET['selected_date']) ? $_GET['selected_date'] : $today;

$totalVisitors = 0;
$totalExaminees = 0;
$totalInquiries = 0;

// Visitors count
$sqlVisitors = "SELECT COUNT(*) AS total FROM visitors WHERE visit_date = ?";
$stmt = $conn->prepare($sqlVisitors);
$stmt->bind_param("s", $selectedDate);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $row = $result->fetch_assoc()) {
    $totalVisitors = $row['total'];
}
$stmt->close();

// Examinees count
$sqlExaminees = "SELECT COUNT(*) AS total FROM examinees WHERE exam_date = ?";
$stmt = $conn->prepare($sqlExaminees);
$stmt->bind_param("s", $selectedDate);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $row = $result->fetch_assoc()) {
    $totalExaminees = $row['total'];
}
$stmt->close();

// Inquiries count
$sqlInquiries = "SELECT COUNT(*) AS total FROM inquiries WHERE inquiry_date = ?";
$stmt = $conn->prepare($sqlInquiries);
$stmt->bind_param("s", $selectedDate);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $row = $result->fetch_assoc()) {
    $totalInquiries = $row['total'];
}
$stmt->close();
?>
<!doctype html>
<html lang="en">
    <?php include 'components/head.php'; ?>
<body>
<?php include 'components/nav-bar.php'; ?>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <?php include 'components/side-bar.php'; ?>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">

            <!-- PAGE TITLE -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <!-- DATE PICKER -->
            <form method="GET" class="mb-4">
                <label for="selected_date" class="form-label">Select Date:</label>
                <input type="date" id="selected_date" name="selected_date" class="form-control" 
                       value="<?php echo htmlspecialchars($selectedDate); ?>">
                <button type="submit" class="btn btn-primary mt-2">Filter</button>
            </form>

            <!-- CARDS CONTAINER -->
            <div class="row">

                <!-- TOTAL VISITORS -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="card-title">Visitors</h5>
                            <h2 class="text-primary"><?php echo number_format($totalVisitors); ?></h2>
                        </div>
                    </div>
                </div>

                <!-- TOTAL EXAMINEES -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="card-title">Examinees</h5>
                            <h2 class="text-success"><?php echo number_format($totalExaminees); ?></h2>
                        </div>
                    </div>
                </div>

                <!-- TOTAL INQUIRIES -->
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="card-title">Inquiries</h5>
                            <h2 class="text-warning"><?php echo number_format($totalInquiries); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
<script src="js/dashboard.js"></script>

</body>
</html>