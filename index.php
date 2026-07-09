<?php
include 'config.php';
session_start();

$message = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Username sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if (mysqli_query($conn, $query)) {
            $message = "Registrasi berhasil! Silahkan login.";
        } else {
            $message = "Gagal registrasi.";
        }
    }
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit;
        }
    }
    $message = "Username atau password salah!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Sistem Informasi Data BPS</h2>
        
        <?php if($message != ""): ?>
            <div class="bg-blue-100 text-blue-800 p-3 rounded mb-4 text-sm text-center font-medium">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="" method="POST" class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700">Masuk</h3>
            <div>
                <label class="block text-sm font-medium text-gray-600">Username</label>
                <input type="text" name="username" required class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Password</label>
                <input type="password" name="password" required class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <button type="submit" name="login" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700 font-semibold transition">Login</button>
        </form>

        <hr class="my-6 border-gray-300">

        <!-- Form Register -->
        <form action="" method="POST" class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-700">Belum Punya Akun? Daftar</h3>
            <div>
                <label class="block text-sm font-medium text-gray-600">Username Baru</label>
                <input type="text" name="username" required class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-green-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Password Baru</label>
                <input type="password" name="password" required class="w-full mt-1 p-2 border rounded focus:ring-2 focus:ring-green-500 outline-none">
            </div>
            <button type="submit" name="register" class="w-full bg-green-600 text-white p-2 rounded hover:bg-green-700 font-semibold transition">Daftar Akun</button>
        </form>
    </div>

</body>
</html>