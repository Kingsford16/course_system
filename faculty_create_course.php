<?php
include('header.php');
check_login();
if($_SESSION['role'] != 'faculty') die("Access denied");

if(isset($_POST['create'])) {
    $title = $_POST['title'];
    $desc  = $_POST['description'];
    $faculty_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO courses(title, description, faculty_id) VALUES (?,?,?)");
    $stmt->bind_param("ssi", $title, $desc, $faculty_id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<h2>Create New Course</h2>
<form method="POST">
<input type="text" name="title" class="form-control mb-2" placeholder="Course Title" required>
<textarea name="description" class="form-control mb-2" placeholder="Course Description"></textarea>
<button name="create" class="btn btn-success">Create</button>
</form>

<?php include('footer.php'); ?>
