<?php
session_start();
require_once __DIR__ . '/function/connectdb.php';
require_once __DIR__ . '/function/examinees.php';

if (isset($_POST['delete'])) {
    $id = $_POST['id'] ?? 0;
    if ($id &&  deleteExaminee($id)) {
        $_SESSION['msg'] = 'Examinee deleted successfully!';
        header('Location: examinees.php');
        exit;
    }
}

$title = 'Examinees';



include __DIR__ . '/components/head.php';
include __DIR__ . '/components/nav-bar.php';
?>

<div class="container-fluid">
    <div class="row">

       
        <?php include __DIR__ . '/components/side-bar.php'; ?>

       
        <main role="main" class="col-md-9 col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 mb-0">Examinees</h1>
                <a href="examinee-form.php" class="btn btn-sm btn-success text-white">
                    <span data-feather="plus"></span> Add Examinee
                </a>
            </div>

         
            <form method="post" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="txtsearch" class="form-control" placeholder="Search Examinee">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="search" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>


            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-success"><?= $_SESSION['msg'] ?></div>
                <?php unset($_SESSION['msg']); ?>
            <?php endif; ?>

            <?php
    
            if (isset($_POST['search'])) {
                $search = $_POST['txtsearch'] ?? '';
                $examinees = findExaminees($search);
            } else {
                $examinees = getAllExaminees();
            }

            function formatExamDate($datetimeString) {
                if (!$datetimeString) return '';
                $ts = strtotime($datetimeString);
                if ($ts === false) return $datetimeString;
                return date('d M Y', $ts);
            }
            ?>

            <div class="table-responsive">
                <table class="table table-sm table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Exam Date</th>
                            <th>Lastname</th>
                            <th>Firstname</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>School</th>
                            <th>Purpose</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($examinees)): ?>
                        <?php foreach ($examinees as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['id']) ?></td>
                            <td><?= formatExamDate($e['exam_date']) ?></td>
                            <td><?= htmlspecialchars($e['last_name']) ?></td>
                            <td><?= htmlspecialchars($e['first_name']) ?></td>
                            <td><?= htmlspecialchars($e['contact_number']) ?></td>
                            <td><?= htmlspecialchars($e['address']) ?></td>
                            <td><?= htmlspecialchars($e['school_name']) ?></td>
                            <td><?= htmlspecialchars($e['purpose']) ?></td>

                            <td>
                                <div class="btn-group" role="group">
                                    <a href="edit-examinees.php?id=<?= $e['id'] ?>" class="btn btn-sm btn-primary text-white">
                                        <span data-feather="edit"></span>
                                    </a>

                                    <form method="post" onsubmit="return confirm('Delete this examinee?');" style="display:inline-block;">
                                        <input type="hidden" name="id" value="<?= $e['id'] ?>">
                                        <button class="btn btn-sm btn-danger" name="delete">
                                            <span data-feather="trash-2"></span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="9" class="text-center">No examinees found.</td></tr>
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
