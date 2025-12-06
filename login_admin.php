<?php
session_start();
include "koneksi.php";

// Jika sudah login → langsung ke dashboard
if (isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = "";

// PROSES LOGIN
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // cek ke database
    $query = mysqli_query($koneksi, 
        "SELECT * FROM admin_login WHERE username='$username' AND password=MD5('$password')"
    );

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin OSIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex items-center justify-center min-h-screen">

        <div class="bg-white shadow-lg rounded-2xl p-10 w-full max-w-md">

            <h1 class="text-3xl font-bold text-center text-red-600 mb-8">
                Login Admin
            </h1>

            <form method="POST" class="space-y-6">

                <div>
                    <label class="font-semibold">Username</label>
                    <input type="text" name="username" required
                        class="w-full mt-2 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-red-500">
                </div>

                <div>
                    <label class="font-semibold">Password</label>
                    <input type="password" name="password" required
                        class="w-full mt-2 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-red-500">
                </div>

                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl text-lg font-semibold transition">
                    Masuk
                </button>

            </form>

            <?php if ($error): ?>
                <p class="text-center text-red-600 mt-4"><?= $error; ?></p>
            <?php endif; ?>

        </div>

    </div>

</body>
</html>
