<?php include('header.php'); ?>

<?php
if (isset($_POST['register'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role  = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $name, $email, $pass, $role);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
    }
}
?>

<h2>Register</h2>
<form method="POST" class="mt-3">
<input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<select name="role" class="form-control mb-2">
<option value="student">Student</option>
<option value="faculty">Faculty</option>
</select>
<button name="register" class="btn btn-success">Register</button>
</form>

<?php include('footer.php'); ?>
