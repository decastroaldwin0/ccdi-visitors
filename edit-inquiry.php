<?php
session_start();
require_once __DIR__ . '/function/inquiry.php';
$title = 'Edit Inquiry';

// DEFAULT VALUES
$id = "";
$inquiry_date = "";
$last_name = "";
$first_name = "";
$contact_number = "";
$address = "";
$school_office_name = "";
$purpose = "";

$errorMessage = "";


if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (!isset($_GET["id"])) {
        header("location: inquiries.php");
        exit;
    }

    $id = $_GET["id"];
    $inquiry = getInquiryById($id); // must exist in inquiry.php

    if (!$inquiry) {
        header("location: inquiries.php");
        exit;
    }

    // FILL FIELDS
    $inquiry_date      = $inquiry["inquiry_date"];
    $last_name         = $inquiry["last_name"];
    $first_name        = $inquiry["first_name"];
    $contact_number    = $inquiry["contact_number"];
    $address           = $inquiry["address"];
    $school_office_name= $inquiry["school_office_name"];
    $purpose           = $inquiry["purpose"];
}


else {
    $id               = $_POST["id"];
    $inquiry_date     = $_POST["inquiry_date"];
    $last_name        = $_POST["last_name"];
    $first_name       = $_POST["first_name"];
    $contact_number   = $_POST["contact_number"];
    $address          = $_POST["address"];
    $school_office_name = $_POST["school_office_name"];
    $purpose          = $_POST["purpose"];

    do {
        if (empty($inquiry_date) || empty($last_name) || empty($first_name) || empty($contact_number) ||
            empty($address) || empty($school_office_name) || empty($purpose)) {
            $errorMessage = "All fields are required.";
            break;
        }

    
        if (!updateInquiry($id, $inquiry_date, $last_name, $first_name, $contact_number, $address, $school_office_name, $purpose)) {
            $errorMessage = "Failed to update inquiry.";
            break;
        }

        $_SESSION['msg'] = 'Inquiry updated successfully!';
        header("location: inquiries.php");
        exit;

    } while (false);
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

    <main class="col-md-9 ml-sm-auto col-lg-10 px-md-4">

      <div class="pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Inquiry</h1>
      </div>

      <div class="col-md-6">

   
        <?php if (!empty($errorMessage)): ?>
          <div class="alert alert-danger"><?= $errorMessage ?></div>
        <?php endif; ?>

        <form method="post">

          <input type="hidden" name="id" value="<?= $id ?>">

          <div class="form-group">
            <label>Inquiry Date</label>
            <input type="date" class="form-control" name="inquiry_date"
                   value="<?= !empty($inquiry_date) ? date('Y-m-d', strtotime($inquiry_date)) : '' ?>">
          </div>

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
            <label>Purpose</label>
            <input type="text" class="form-control" name="purpose" value="<?= $purpose ?>">
          </div>

          <button type="reset" class="btn btn-secondary">Reset</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>

        </form>

      </div>
    </main>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/feather-icons"></script>
<script> feather.replace(); </script>

</body>
</html>