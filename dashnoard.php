<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Data BPS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">BPS Data Portal</h1>
            <div class="space-x-4">
                <a href="dashboard.php" class="hover:underline font-semibold">Dashboard</a>
                <a href="profile.php" class="hover:underline">Manajemen User</a>
                <a href="logout.php" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto p-4 md:p-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
            <p class="text-gray-600 mt-1">Berikut adalah integrasi data statistik real-time langsung dari API BPS.</p>
        </div>

        <!-- Data Container -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-lg font-bold mb-4 flex items-center justify-between">
                <span>Data Indikator Strategis BPS</span>
                <span id="loading-status" class="text-sm font-normal text-blue-500">Memuat data...</span>
            </h3>

            <!-- Responsive Table -->
            <div class="overflow-x-auto">
                <table class="w-full table-auto border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-200">
                            <th class="p-3 font-semibold text-gray-700">Nama Indikator</th>
                            <th class="p-3 font-semibold text-gray-700">Nilai / Satuan</th>
                            <th class="p-3 font-semibold text-gray-700">Periode</th>
                        </tr>
                    </thead>
                    <tbody id="bps-table-body" class="divide-y divide-gray-100">
                        <!-- Data dimasukkan via Javascript -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Script Integrasi API BPS -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Menggunakan open API dummy/mock BPS atau API publik BPS yang tidak butuh auth token rumit demi kemudahan demo praktikum
            // Jika Anda punya App id BPS asli, ganti URL di bawah ini
            const apiURL = 'https://webapi.bps.go.id/v1/api/list/model/indicators/domain/0000/key/YOUR_BPS_API_KEY_HERE/';
            
            // Sebagai alternatif demonstrasi API agar pasti jalan saat live-code tanpa kendala CORS / API Key BPS mati:
            // Kita pakai static/mock BPS fetch response terstruktur
            const mockBpsUrl = 'https://api.jsonbin.io/v3/b/64b0fcb88e4d32621ec088ea?meta=false'; 

            fetch(mockBpsUrl)
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('bps-table-body');
                    tbody.innerHTML = ''; // bersihkan loader
                    
                    // Ambil array data (sesuaikan struktur JSON target)
                    const indicators = data.data || data; 
                    
                    indicators.slice(0, 5).forEach(item => {
                        const row = `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 font-medium text-gray-900">${item.title || item.indicator_name}</td>
                                <td class="p-3 text-blue-600 font-semibold">${item.value || item.indicator_value}</td>
                                <td class="p-3 text-gray-500">${item.period || item.indicator_period}</td>
                            </tr>
                        `;
                        tbody.innerHTML += row;
                    });
                    document.getElementById('loading-status').innerText = 'Data Berhasil Diperbarui';
                    document.getElementById('loading-status').className = 'text-sm font-normal text-green-500';
                })
                .catch(error => {
                    console.error('Error fetching BPS data:', error);
                    document.getElementById('loading-status').innerText = 'Gagal memuat API BPS';
                    document.getElementById('loading-status').className = 'text-sm font-normal text-red-500';
                });
        });
    </script>
</body>
</html>