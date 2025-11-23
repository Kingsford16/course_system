<?php
include('header.php');
check_login();
if($_SESSION['role'] != 'faculty') die("Access denied");

$faculty_id = $_SESSION['user_id'];

if(isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE course_requests SET status='approved' WHERE id=$id");
    header("Location: faculty_manage_requests.php");
    exit;
}

if(isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $conn->query("UPDATE course_requests SET status='rejected' WHERE id=$id");
    header("Location: faculty_manage_requests.php");
    exit;
}

$requests = $conn->query("
SELECT cr.id AS req_id, u.name AS student, c.title AS course, cr.status
FROM course_requests cr
JOIN users u ON u.id = cr.student_id
JOIN courses c ON c.id = cr.course_id
WHERE c.faculty_id = $faculty_id
");
?>

<h2>Manage Course Requests</h2>
<table class="table table-bordered">
<tr><th>Student</th><th>Course</th><th>Status</th><th>Actions</th></tr>
<?php while($r = $requests->fetch_assoc()): ?>
<tr>
<td><?= $r['student'] ?></td>
<td><?= $r['course'] ?></td>
<td><?= ucfirst($r['status']) ?></td>
<td>
<a href="?approve=<?= $r['req_id'] ?>" class="btn btn-success btn-sm">Approve</a>
<a href="?reject=<?= $r['req_id'] ?>" class="btn btn-danger btn-sm">Reject</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php include('footer.php'); ?>
