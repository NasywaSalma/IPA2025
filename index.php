<?php
session_start();
require 'koneksi.php'; 

if (isset($_POST['register'])) {

    // Jika login sebagai admin
    if ($_POST["username"] == "admin" && $_POST["password"] == "admin") {
        $_SESSION['register'] = true;
        $_SESSION['username'] = "admin";
        header("Location: admin/dashboard.php");
        exit;
    }

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Nama tidak ditemukan!";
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

<body >
    <div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="card p-4 shadow-lg" style="width: 22rem;" data-aos="fade-up" data-aos-duration="800" data-aos-easing="ease-in-out">
            <h2 class="text-center mb-3" data-aos="fade-down" data-aos-delay="200">Login admin</h2>
            <img src="img/logo.jpg" class="logo mb-3 mx-auto d-block rounded-circle shadow" alt="Logo" style="width:100px;" data-aos="zoom-in" data-aos-delay="400">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center py-2" data-aos="fade-in" data-aos-delay="200"><?= $error ?></div>
            <?php endif; ?>
            <form method="post" data-aos="fade-up" data-aos-delay="400">
                <div class="mb-3">
                    <label for="username" class="form-label">Username:</label>
                    <input id="username" name="username" required type="text" class="form-control" />
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password:</label>
                    <input id="password" name="password" required type="password" class="form-control">
                </div>
                <button class="btn btn-success w-100" type="submit" data-aos="zoom-in" data-aos-delay="600" name="register">Login</button>
                <div class="text-center mt-2">Register <a class="here" href="register.php">Here</a></div>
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