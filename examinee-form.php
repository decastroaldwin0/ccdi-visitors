<?php
session_start();
$title = 'New Examinee';

require_once __DIR__ . '/function/connectdb.php';
require_once __DIR__ . '/function/examinees.php';

$errorMessage = "";
$last_name = $first_name = $contact_number = $address = $school_name = $purpose = "";
$exam_date = "";

if (isset($_POST['insert'])) {
    $last_name      = trim($_POST['last_name']);
    $first_name     = trim($_POST['first_name']);
    $contact_number = trim($_POST['contact_number']);
    $address        = trim($_POST['address']);
    $school_name    = trim($_POST['school_name']);
    $purpose        = trim($_POST['purpose']);
    $exam_date      = trim($_POST['exam_date']);

    // VALIDATION
    if (
        $last_name === "" || $first_name === "" || $contact_number === "" ||
        $address === "" || $school_name === "" || $purpose === "" || $exam_date === ""
    ) {
        $errorMessage = "All fields are required!";
    } else {
        // INSERT TO DB
        if (addExaminee($exam_date, $last_name, $first_name, $contact_number, $address, $school_name, $purpose)) {
            $_SESSION['msg'] = "Examinee added successfully!";
            header("Location: examinees.php");
            exit;
        } else {
            $errorMessage = "Failed to add examinee.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<?php include 'components/head.php'; ?>
<body>
<?php include 'components/nav-bar.php'; ?>

<div class="container-fluid">
    <div class="row">

        <?php include 'components/side-bar.php'; ?>

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center 
                        pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">New Examinee</h1>
            </div>

            <div class="col-md-6">

                <!-- ERROR MESSAGE -->
                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-danger">
                        <?= $errorMessage ?>
                    </div>
                <?php endif; ?>

                <!-- FORM -->
                <form method="post">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="last_name" value="<?= $last_name ?>">
                        </div>

                        <div class="form-group col-md-6">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="first_name" value="<?= $first_name ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" class="form-control" name="contact_number" value="<?= $contact_number ?>">
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control" name="address" value="<?= $address ?>">
                    </div>

                    <div class="form-group">
                        <label>School Name</label>
                        <input type="text" class="form-control" name="school_name" value="<?= $school_name ?>">
                    </div>

                    <!-- CALENDAR DATE -->
                    <div class="form-group">
                        <label>Exam Date</label>
                        <input type="date" class="form-control" name="exam_date"
                               value="<?= !empty($exam_date) ? date('Y-m-d', strtotime($exam_date)) : '' ?>">
                    </div>

              
                    <div class="form-group">
                        <label>Exam Date </label>
                        <input type="text" class="form-control" name="exam_date"
                               value="<?= $exam_date ?>" placeholder="DD MMM YYYY">
                    </div>

                    <div class="form-group">
                        <label>Purpose</label>
                        <select class="form-control" name="purpose">
                            <option value="">Select purpose</option>
                            <option value="Exam" <?= $purpose == "Exam" ? "selected" : "" ?>>Exam</option>
                            <option value="Entrance Test" <?= $purpose == "Entrance Test" ? "selected" : "" ?>>Entrance Test</option>
                            <option value="Assessment" <?= $purpose == "Assessment" ? "selected" : "" ?>>Assessment</option>
                        </select>
                    </div>

                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" name="insert" class="btn btn-primary">Save Examinee</button>
                </form>

            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
<script> feather.replace(); </script>
</body>
</html>
