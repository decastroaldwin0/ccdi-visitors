<?php
session_start();
$title = 'Inquiries';

require_once __DIR__ . '/function/connectdb.php';
require_once __DIR__ . '/function/inquiry.php';

include __DIR__ . '/components/head.php';
include __DIR__ . '/components/nav-bar.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <?php include __DIR__ . '/components/side-bar.php'; ?>

        <!-- MAIN CONTENT -->
        <main role="main" class="col-md-9 col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 mb-0">Inquiries</h1>
                <a href="inquiry-form.php" class="btn btn-sm btn-success text-white">
                    <span data-feather="plus"></span> Add Inquiry
                </a>
            </div>

            <!-- SEARCH FORM -->
            <form method="post" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="txtsearch" class="form-control" placeholder="Search Inquiry">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="search" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>

            <!-- SUCCESS MESSAGE -->
            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-success"><?= $_SESSION['msg'] ?></div>
                <?php unset($_SESSION['msg']); ?>
            <?php endif; ?>

            <!-- INQUIRIES TABLE -->
            <div class="table-responsive">
                <table class="table table-sm table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Lastname</th>
                            <th>Firstname</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>School/Office</th>
                            <th>Purpose</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $inquiries = [];
                    if (isset($_POST['search'])) {
                        $search = $_POST['txtsearch'] ?? '';
                        $inquiries = findInquiries($search);
                    } else {
                        $inquiries = getAllInquiries();
                    }

                    function formatInquiryDate($datetimeString) {
                        if (!$datetimeString) return '';
                        $ts = strtotime($datetimeString);
                        if ($ts === false) return $datetimeString;
                        return date('d M Y', $ts);
                    }

                    if (isset($_POST['delete'])) {
                        $id = $_POST['id'] ?? 0;
                        if ($id && deleteInquiry($id)) {
                            $_SESSION['msg'] = 'Inquiry deleted successfully!';
                            header('Location: inquiries.php');
                            exit;
                        }
                    }
                    ?>

                    <?php if (!empty($inquiries)): ?>
                        <?php foreach ($inquiries as $inq): ?>
                            <tr>
                                <td><?= htmlspecialchars($inq['id']) ?></td>
                                <td><?= formatInquiryDate($inq['inquiry_date']) ?></td>
                                <td><?= htmlspecialchars($inq['last_name']) ?></td>
                                <td><?= htmlspecialchars($inq['first_name']) ?></td>
                                <td><?= htmlspecialchars($inq['contact_number']) ?></td>
                                <td><?= htmlspecialchars($inq['address']) ?></td>
                                <td><?= htmlspecialchars($inq['school_office_name']) ?></td>
                                <td><?= htmlspecialchars($inq['purpose']) ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="edit-inquiry.php?id=<?= $inq['id'] ?>" class="btn btn-sm btn-primary text-white">
                                            <span data-feather="edit"></span>
                                        </a>
                                        <form method="post" onsubmit="return confirm('Delete this inquiry?');" style="display:inline-block;">
                                            <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                                            <button class="btn btn-sm btn-danger" name="delete">
                                                <span data-feather="trash-2"></span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center">No inquiries found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
    feather.replace();
</script>