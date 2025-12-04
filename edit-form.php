<?php
session_start();
$title = 'Visitors';


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ccdi_db";

$conn = new mysqli($servername, $username, $password, $dbname);

$id = "";
$last_name = "";
$first_name = "";
$contact_number = "";
$address = "";
$school_office_name = "";
$purpose = "";
$visit_date = "";

$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {

    if (!isset($_GET["id"])) {
        header("location: new-visitor.php");
        exit;
    }

    $id = $_GET["id"];

    $sql = "SELECT * FROM visitors WHERE id = '$id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location: new-visitor.php");
        exit;
    }

    $last_name = $row["last_name"];
    $first_name = $row["first_name"];
    $contact_number = $row["contact_number"];
    $address = $row["address"];
    $school_office_name = $row["school_office_name"];
    $purpose = $row["purpose"];
    $visit_date = $row["visit_date"];
}

else {
    $id = $_POST["id"];
    $last_name = $_POST["last_name"];
    $first_name = $_POST["first_name"];
    $contact_number = $_POST["contact_number"];
    $address = $_POST["address"];
    $school_office_name = $_POST["school_office_name"];
    $purpose = $_POST["purpose"];
    $visit_date = $_POST["visit_date"];

    do {
        if (empty($last_name) || empty($first_name) || empty($contact_number) ||
            empty($address) || empty($school_office_name) || empty($purpose) || empty($visit_date)) {
            $errorMessage = "All fields are required.";
            break;
        }

        $sql = "UPDATE visitors SET 
                    last_name = '$last_name',
                    first_name = '$first_name',
                    contact_number = '$contact_number',
                    address = '$address',
                    school_office_name = '$school_office_name',
                    purpose = '$purpose',
                    visit_date = '$visit_date'
                WHERE id = '$id'";

        $result = $conn->query($sql);

        if (!$result) {
            $errorMessage = "Invalid query: " . $conn->error;
            break;
        }

        $_SESSION['action'] = 'Update';
        $_SESSION['msg'] = 'Visitor updated successfully!';
        header("location: new-visitor.php");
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
        <h1 class="h2">Update Visitor</h1>
      </div>

      <div class="col-md-6">

        <?php if (!empty($errorMessage)): ?>
          <div class="alert alert-danger"><?= $errorMessage ?></div>
        <?php endif; ?>

        <form method="post">
          <input type="hidden" name="id" value="<?= $id ?>">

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
            <label>Purpose of Visit</label>
            <input type="text" class="form-control" name="purpose" value="<?= $purpose ?>">
          </div>

          <div class="form-group">
            <label>Visit Date</label>
            <input type="text" class="form-control" name="visit_date" value="<?= $visit_date ?>" placeholder="DD MMM YYYY">
          </div>

          <button type="reset" class="btn btn-secondary">Reset</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </form>

      </div>
    </main>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons"></script>
<script> feather.replace(); </script>

</body>
</html>