<?php
include 'koneksi.php';


if (isset($_POST['submit'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Cek apakah username sudah ada
    $cek = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $query = "INSERT INTO users (
            fullname, username, email, password
        ) VALUES (
            '$fullname', '$username', '$email', '$password'
        )";

        mysqli_query($conn, $query);
        header("Location: login.php");
        exit;
    }

}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login admin</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<style>
    .pendaftarn a {
        text-decoration: none;
        color: #eb99caff;
    }
</style>
<body >
    <div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card p-4 shadow-lg" style="width: 22rem;" data-aos="fade-up" data-aos-duration="800" data-aos-easing="ease-in-out">
            <h2 class="text-center mb-3" data-aos="fade-down" data-aos-delay="200">Register</h2>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center py-2" data-aos="fade-in" data-aos-delay="200"><?= $error ?></div>
            <?php endif; ?>
            <form method="post" data-aos="fade-up" data-aos-delay="400">
                <div class="mb-3">
                    <label for="fullname" class="form-label">Fullname:</label>
                    <input id="fullname" name="fullname" required type="text" class="form-control" />
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username:</label>
                    <input id="username" name="username" required type="text" class="form-control" />
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input id="email" name="email" required type="text" class="form-control" />
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password:</label>
                    <input id="password" name="password" required type="password" class="form-control">
                </div>
                <button class="btn btn-success w-100" type="submit" data-aos="zoom-in" data-aos-delay="600" name="submit">Register</button>
                <div class="dang">already have an account? <a href="index.php">Login</a></div> 
            </form>
            <hr data-aos="fade-in" data-aos-delay="600">
    
        </div>
    </div>
</body>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,
    duration: 1000,
    easing: 'ease-in-out',
  });
</script>
</html>