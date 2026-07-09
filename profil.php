<?php
include 'config.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['username'];
$msg = "";

// Tambah data ke TiDB
if (isset($_POST['add_note'])) {
    $note = mysqli_real_escape_string($conn, $_POST['note_content']);
    mysqli_query($conn, "INSERT INTO user_notes (username, note) VALUES ('$user', '$note')");
    $msg = "Catatan berhasil disimpan ke TiDB!";
}

// Ambil data dari TiDB
$notes_query = mysqli_query($conn, "SELECT * FROM user_notes WHERE username='$user' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Catatan - TiDB</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-blue-600 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">BPS Data Portal</h1>
            <div class="space-x-4">
                <a href="dashboard.php" class="hover:underline">Dashboard</a>
                <a href="profile.php" class="hover:underline font-semibold">Manajemen User</a>
                <a href="logout.php" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-4 md:p-8 max-w-2xl">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
            <h2 class="text-xl font-bold mb-4">Simpan Catatan Analisis ke TiDB Cloud</h2>
            
            <?php if($msg != ""): ?>
                <div class="p-3 bg-green-100 text-green-800 rounded mb-4 text-sm font-medium">
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                <textarea name="note_content" required placeholder="Tulis analisis data BPS Anda di sini..." class="w-full p-3 border rounded h-28 focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                <button type="submit" name="add_note" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition font-medium">Simpan ke Cloud</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold mb-3 text-gray-700">Riwayat Catatan Anda di Database:</h3>
            <ul class="space-y-3">
                <?php 
                if(mysqli_num_rows($notes_query) > 0) {
                    while($row = mysqli_fetch_assoc($notes_query)) {
                        echo "<li class='p-3 bg-gray-50 rounded border border-gray-100 text-sm text-gray-600'><p class='font-bold text-gray-800'>Catatan ID #".$row['id'].":</p> ".$row['note']."</li>";
                    }
                } else {
                    echo "<p class='text-gray-400 text-sm italic'>Belum ada catatan yang tersimpan.</p>";
                }
                ?>
            </ul>
        </div>
    </main>

</body>
</html>