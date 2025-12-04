<?php
session_start();
$title = 'Visitors';


include 'function/new-visitors.php';

$errorMessage = "";
$last_name = $first_name = $contact_number = $address = $school_office_name = $purpose = $visit_date = "";

if (isset($_POST['insert'])) {
    $last_name        = trim($_POST['last_name']);
    $first_name       = trim($_POST['first_name']);
    $contact_number   = trim($_POST['contact_number']);
    $address          = trim($_POST['address']);
    $school_office_name = trim($_POST['school_office_name']);
    $purpose          = trim($_POST['purpose']);
    $visit_date       = trim($_POST['visit_date']);

    // VALIDATION — CHECK EMPTY
    if ($last_name === "" || $first_name === "" || $contact_number === "" || 
        $address === "" || $school_office_name === "" || $purpose === "" || $visit_date === "") {
        $errorMessage = "All fields are required!";
    } else {
        // INSERT INTO DATABASE
        if (addVisitor($last_name, $first_name, $contact_number, $address, $school_office_name, $purpose, $visit_date)) {
            $_SESSION['action'] = 'Add';
            $_SESSION['msg'] = 'Visitor added successfully!';
            header('location: new-visitor.php');
            exit;
        } else {
            $errorMessage = "Failed to add visitor.";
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
        <h1 class="h2">New Visitor</h1>        
      </div>

      <div class="col-md-6">

        <!-- ERROR MESSAGE -->
        <?php if (!empty($errorMessage)): ?>
          <div class="alert alert-danger">
            <?= $errorMessage ?>
          </div>
        <?php endif; ?>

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
            <label>School/Office Name</label>
            <input type="text" class="form-control" name="school_office_name" value="<?= $school_office_name ?>">
          </div>

         <div class="form-group">
    <label>Visit Date</label>
    <input type="date" class="form-control" name="visit_date" value="<?= !empty($visit_date) ? date('Y-m-d', strtotime($visit_date)) : '' ?>">
</div>

<div class="form-group">
                        <label>Purpose</label>
                        <select class="form-control" name="purpose">
                            <option value="">Select purpose</option>
                            <option value="Exam" <?= $purpose == "Exam" ? "selected" : "" ?>>Exam</option>
                            <option value="Entrance Test" <?= $purpose == "Entrance Test" ? "selected" : "" ?>>inquiry</option>
                        </select>
                    </div>
                                

          <div class="form-group">
            <label>Visit Date</label>
            <input type="text" class="form-control" name="visit_date" value="<?= $visit_date ?>" placeholder="DD MMM YYYY">
          </div>

          <button type="reset" class="btn btn-secondary">Reset</button>
          <button type="submit" class="btn btn-primary" name="insert">Save</button>
        </form>
      </div>
      
    </main>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons@4.28.0/dist/feather.min.js"></script>
<script> feather.replace(); </script>
</body>
</html>