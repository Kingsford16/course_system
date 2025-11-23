<?php
include('header.php');
check_login();
?>

<h1>Welcome, <?= $_SESSION['name'] ?></h1>

<?php if($_SESSION['role'] == 'faculty'): ?>
<a href="faculty_create_course.php" class="btn btn-primary mb-2">Create Course</a>
<a href="faculty_manage_requests.php" class="btn btn-secondary mb-2">Manage Course Requests</a>
<?php else: ?>
<a href="student_request_course.php" class="btn btn-primary mb-2">Request to Join Course</a>
<a href="student_dashboard_courses.php" class="btn btn-secondary mb-2">View My Courses</a>
<?php endif; ?>

<a href="logout.php" class="btn btn-danger">Logout</a>

<?php
// Optional: show student's pending and approved requests here as well
if($_SESSION['role'] == 'student'):
$requests = $conn->query("
    SELECT c.title, cr.status 
    FROM course_requests cr 
    JOIN courses c ON cr.course_id = c.id 
    WHERE cr.student_id = {$_SESSION['user_id']}
");
?>

<h3 class="mt-4">Your Course Requests</h3>
<table class="table table-bordered">
<tr><th>Course</th><th>Status</th></tr>
<?php while($r = $requests->fetch_assoc()): ?>
<tr>
<td><?= $r['title'] ?></td>
<td><?= ucfirst($r['status']) ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php endif; ?>

<?php include('footer.php'); ?>
