<?php
include 'koneksi.php';

// Mengambil data pengaturan
$query_settings = mysqli_query($conn, "SELECT * FROM general_settings LIMIT 1");
$data_umum = mysqli_fetch_assoc($query_settings) ?: [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi - Desa Pripih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="path/to/logo.png" alt="Logo" class="h-10 w-10 object-contain">
                <div>
                    <h1 class="font-bold text-lg text-emerald-800 leading-tight">Desa Pripih</h1>
                    <p class="text-xs text-gray-500">Kabupaten Kulon Progo</p>
                </div>
            </div>
            <div class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="index.php" class="hover:text-emerald-600 transition">Home</a>
                <a href="index.php#profil" class="hover:text-emerald-600 transition">Profil Desa</a>
                <a href="index.php#infografis" class="hover:text-emerald-600 transition">Infografis</a>
                <a href="index.php#listing" class="hover:text-emerald-600 transition">Listing</a>
                <a href="index.php#idm" class="hover:text-emerald-600 transition">IDM</a>
                <a href="index.php#berita" class="hover:text-emerald-600 transition">Berita</a>
                <a href="index.php#ppid" class="hover:text-emerald-600 transition">PPID</a>
                <a href="login.php" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                    <i class="fas fa-user-shield mr-1"></i>Login Admin
                </a>
            </div>
        </div>
    </nav>

    <section class="pt-24 pb-16 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-emerald-800 mb-4">Struktur Organisasi dan Tata Kerja</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Pemerintah Desa Pripih terdiri dari berbagai unsur yang bekerja sama untuk melayani masyarakat dan mengembangkan potensi desa.</p>
            </div>

            <!-- Struktur Lengkap -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h3 class="text-2xl font-bold text-emerald-800 mb-6 text-center">Struktur Lengkap Pemerintah Desa Pripih</h3>

                <?php if(!empty($data_umum['foto_sotk_pemimpin'])): ?>
                    <div class="w-full flex justify-center">
                        <img src="uploads/<?= $data_umum['foto_sotk_pemimpin']; ?>" alt="Struktur Organisasi Desa Pripih" class="max-w-full h-auto rounded-lg shadow-lg">
                    </div>
                <?php else: ?>
                    <div class="text-center py-16 bg-gray-100 rounded-lg">
                        <i class="fas fa-sitemap text-6xl text-gray-400 mb-4"></i>
                        <h4 class="text-xl font-semibold text-gray-600 mb-2">Struktur Organisasi Belum Diupload</h4>
                        <p class="text-gray-500">Struktur organisasi lengkap akan segera diupload oleh admin.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Informasi Tambahan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-emerald-50 rounded-xl p-6 border border-emerald-200">
                    <h4 class="text-xl font-bold text-emerald-800 mb-4"><i class="fas fa-users-cog mr-2"></i>Tugas Pokok</h4>
                    <ul class="space-y-2 text-gray-700">
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i>Melaksanakan pemerintahan desa</li>
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i>Menyelenggarakan pembangunan desa</li>
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i>Membina kemasyarakatan desa</li>
                        <li><i class="fas fa-check text-emerald-600 mr-2"></i>Melaksanakan pemberdayaan masyarakat</li>
                    </ul>
                </div>

                <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                    <h4 class="text-xl font-bold text-blue-800 mb-4"><i class="fas fa-balance-scale mr-2"></i>Fungsi</h4>
                    <ul class="space-y-2 text-gray-700">
                        <li><i class="fas fa-check text-blue-600 mr-2"></i>Penyelenggara pemerintahan desa</li>
                        <li><i class="fas fa-check text-blue-600 mr-2"></i>Penyelenggara pembangunan desa</li>
                        <li><i class="fas fa-check text-blue-600 mr-2"></i>Pembina kemasyarakatan desa</li>
                        <li><i class="fas fa-check text-blue-600 mr-2"></i>Pemberdaya masyarakat desa</li>
                    </ul>
                </div>
            </div>

            <!-- Kepala Desa Section -->
            <div class="mt-12 bg-white rounded-xl shadow-lg p-8">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-emerald-800">Kepala Desa</h3>
                    <p class="text-gray-600">Pimpinan Tertinggi Pemerintah Desa Pripih</p>
                </div>

                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="md:w-1/3 flex justify-center">
                        <img src="uploads/<?= $data_umum['foto_kades'] ?? 'default_kades.jpg'; ?>" alt="Kepala Desa" class="w-48 h-48 object-cover rounded-full border-8 border-emerald-100 shadow-lg">
                    </div>

                    <div class="md:w-2/3">
                        <h4 class="text-3xl font-bold text-emerald-800 mb-2"><?= $data_umum['nama_kades'] ?? 'Nama Kepala Desa'; ?></h4>
                        <p class="text-lg text-gray-600 mb-4">Kepala Desa Pripih</p>

                        <div class="bg-emerald-50 p-6 rounded-lg border-l-4 border-emerald-500">
                            <h5 class="font-bold text-emerald-800 mb-3">Sambutan Kepala Desa:</h5>
                            <div class="text-gray-700 leading-relaxed">
                                <?= nl2br($data_umum['sambutan_kades'] ?? 'Sambutan kepala desa akan segera diupdate.'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-emerald-900 text-emerald-100 py-12">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="path/to/logo_white.png" class="w-12 h-12 grayscale brightness-200">
                    <div>
                        <h4 class="font-bold text-white text-lg">Pemerintah Desa Pripih</h4>
                        <p class="text-xs opacity-70">Kecamatan ... Kabupaten Kulon Progo</p>
                    </div>
                </div>
                <p class="text-sm opacity-80 leading-relaxed">Website resmi Pemerintah Desa Pripih sebagai media komunikasi dan transparansi publik.</p>
            </div>

            <div>
                <h5 class="text-white font-bold mb-4">Hubungi Kami</h5>
                <ul class="space-y-3 text-sm opacity-80">
                    <li><i class="fas fa-phone mr-2"></i> 0812-xxxx-xxxx</li>
                    <li><i class="fas fa-envelope mr-2"></i> admin@desapripih.go.id</li>
                    <li><i class="fas fa-map-marker-alt mr-2"></i> Jl. Raya Pripih No. 1</li>
                </ul>
            </div>

            <div>
                <h5 class="text-white font-bold mb-4">Jelajahi</h5>
                <ul class="space-y-2 text-sm opacity-80">
                    <li><a href="https://kemendagri.go.id" class="hover:text-white">Website Kemendagri</a></li>
                    <li><a href="https://kulonprogokab.go.id" class="hover:text-white">Kabupaten Kulon Progo</a></li>
                    <li><a href="#" class="hover:text-white">Cek DPT Online</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center text-xs opacity-50 mt-12 pt-8 border-t border-emerald-800">
            © 2026 Pemerintah Desa Pripih. All rights reserved.
        </div>
    </footer>

</body>
</html>
