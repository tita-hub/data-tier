<?php require '../../config/db.php';
// Jika form dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil nilai input username dan password dari form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Siapkan query untuk mencari user berdasarkan username
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Periksa apakah user ditemukan dan password cocok
    if ($user && password_verify($password, $user['password'])) {
        // Jika cocok, simpan data user ke session
        $_SESSION['admin'] = $user;

        // Redirect ke halaman dashboard atau index setelah login
        header("Location: ../index.php");
        exit();
    } else {
        // Jika login gagal, tampilkan pesan error
        $error = "Username atau password salah.";
    }
}
?>
