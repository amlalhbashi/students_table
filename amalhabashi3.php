<?php
$students = [
    [
        'stdNo' => '10003',
        'stdName' => 'Ahmed Ali',
        'stdEmail' => 'ahmed@gmail.com',
        'stdGPA' => 88.7
    ],
    [
        'stdNo' => '30094',
        'stdName' => 'Mona Khalid',
        'stdEmail' => 'mona@gmail.com',
        'stdGPA' => 78.5
    ],
    [
        'stdNo' => '11002',
        'stdName' => 'Bilal Hamid',
        'stdEmail' => 'bilal@gmail.com',
        'stdGPA' => 89.1
    ],
    [
        'stdNo' => '10005',
        'stdName' => 'Said Ali',
        'stdEmail' => 'said@gmail.com',
        'stdGPA' => 98.7
    ],
    [
        'stdNo' => '10007',
        'stdName' => 'Mohammed Ahmed',
        'stdEmail' => 'mohammed@gmail.com',
        'stdGPA' => 96.7
    ]
];

// حذف الطالب
if (isset($_POST['delete'])) {
    $deleteIndex = $_POST['delete'];
    unset($students[$deleteIndex]);
    $students = array_values($students); // إعادة ترتيب الفهارس
}

// تعديل الطالب
if (isset($_POST['save'])) {
    $editIndex = $_POST['index'];
    $students[$editIndex]['stdNo'] = $_POST['stdNo'];
    $students[$editIndex]['stdName'] = $_POST['stdName'];
    $students[$editIndex]['stdEmail'] = $_POST['stdEmail'];
    $students[$editIndex]['stdGPA'] = $_POST['stdGPA'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="text-center mb-4">Students Information</h2>

    <table class="table table-hover table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Student No</th>
                <th>Name</th>
                <th>Email</th>
                <th>GPA</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $student) { ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <td><?= $student['stdNo']; ?></td>
                <td><?= $student['stdName']; ?></td>
                <td><?= $student['stdEmail']; ?></td>
                <td><?= $student['stdGPA']; ?></td>
                <td>
                    <!-- زر تعديل -->
                    <button 
                        class="btn btn-sm btn-warning"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal"
                        data-index="<?= $index; ?>"
                        data-stdno="<?= $student['stdNo']; ?>"
                        data-stdname="<?= $student['stdName']; ?>"
                        data-stdemail="<?= $student['stdEmail']; ?>"
                        data-stdgpa="<?= $student['stdGPA']; ?>">
                        Edit
                    </button>

                    <!-- زر حذف -->
                    <form action="" method="post" style="display:inline;">
                        <input type="hidden" name="delete" value="<?= $index; ?>">
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="fw-bold text-center">
                    Student number: <?= count($students); ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Modal للتعديل -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="index" id="editIndex">
                        <div class="mb-3">
                            <label class="form-label">Student No</label>
                            <input type="text" name="stdNo" id="editStdNo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="stdName" id="editStdName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="stdEmail" id="editStdEmail" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">GPA</label>
                            <input type="number" step="0.1" name="stdGPA" id="editStdGPA" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="save" class="btn btn-success">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // جافاسكربت لملئ بيانات الفورم داخل المودال
        const editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('editIndex').value = button.getAttribute('data-index');
            document.getElementById('editStdNo').value = button.getAttribute('data-stdno');
            document.getElementById('editStdName').value = button.getAttribute('data-stdname');
            document.getElementById('editStdEmail').value = button.getAttribute('data-stdemail');
            document.getElementById('editStdGPA').value = button.getAttribute('data-stdgpa');
        });
    </script>
</body>
</html>
