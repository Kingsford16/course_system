<?php
include('header.php');
check_login();
if($_SESSION['role'] != 'student') die("Access denied");

// Fetch only approved courses for the student
$approved_courses = $conn->query("
    SELECT c.title, c.description
    FROM course_requests cr
    JOIN courses c ON cr.course_id = c.id
    WHERE cr.student_id = {$_SESSION['user_id']} AND cr.status='approved'
");
?>

<h2>My Approved Courses</h2>

<?php if($approved_courses->num_rows > 0): ?>
<table class="table table-bordered">
<tr><th>Course Title</th><th>Description</th></tr>
<?php while($c = $approved_courses->fetch_assoc()): ?>
<tr>
<td><?= $c['title'] ?></td>
<td><?= $c['description'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>You do not have any approved courses yet.</p>
<?php endif; ?>

<a href="dashboard.php" class="btn btn-secondary mt-2">Back to Dashboard</a>

<?php include('footer.php'); ?>
