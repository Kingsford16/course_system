<?php
include('header.php');
check_login();
if($_SESSION['role'] != 'student') die("Access denied");

$courses = $conn->query("SELECT * FROM courses");

if(isset($_POST['request'])) {
    $course_id = $_POST['course_id'];
    $student_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO course_requests(course_id, student_id) VALUES (?,?)");
    $stmt->bind_param("ii", $course_id, $student_id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<h2>Request to Join Course</h2>
<form method="POST">
<select name="course_id" class="form-select mb-2">
<?php while($c = $courses->fetch_assoc()): ?>
<option value="<?= $c['id'] ?>"><?= $c['title'] ?></option>
<?php endwhile; ?>
</select>
<button name="request" class="btn btn-primary">Send Request</button>
</form>

<?php include('footer.php'); ?>
