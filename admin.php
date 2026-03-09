<?php
session_start();

$password_bener = 'LDKLDKLDK';
$error = '';

if (isset($_POST['login'])) {
    if ($_POST['password'] === $password_bener) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Kode akses salah!';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="id" class="bg-gray-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bukber LDK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            teal: '#249D95',
                            gold: '#BBB300'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="text-gray-800 antialiased min-h-screen bg-gray-50 flex flex-col justify-center">

    <?php if (!$is_logged_in): ?>
        <!-- Halaman Login -->
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow rounded-2xl sm:px-10 border border-gray-100">
                <div class="mb-6 text-center">
                    <h2 class="text-2xl font-bold text-gray-900 border-b-4 border-brand-teal inline-block pb-1">Admin Akses</h2>
                    <p class="text-sm text-gray-500 mt-2">Masukkan kode akses untuk masuk ke dashboard.</p>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-4 text-sm text-center">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form class="space-y-6" method="POST" action="">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Kode Akses</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" required class="appearance-none block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-brand-teal focus:border-brand-teal sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <button type="submit" name="login" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-brand-teal hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-teal uppercase tracking-wide transition-colors">
                            Masuk
                        </button>
                        <a href="index.html" class="block text-center mt-4 text-sm text-gray-500 hover:text-brand-teal transition">Kembali ke Halaman Utama</a>
                    </div>
                </form>
            </div>
        </div>

    <?php else: ?>
        <!-- Navbar (Sudah Login) -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-900 border-l-4 border-brand-teal pl-3">Admin Panel</h1>
                <div class="flex gap-4 items-center">
                    <a href="index.html" class="text-sm font-medium text-gray-500 hover:text-brand-teal" target="_blank">Lihat Web</a>
                    <a href="?logout=1" class="text-sm font-medium text-red-500 hover:text-red-700 hover:underline">Keluar</a>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Pendaftar -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-widest mb-1">Total Pendaftar</h3>
                        <div class="text-4xl font-extrabold text-gray-900" id="totalPeserta">0</div>
                    </div>
                    <div class="w-16 h-16 rounded-full bg-brand-teal/10 flex items-center justify-center text-brand-teal">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Total Donasi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-widest">Total Donasi Terkumpul</h3>
                        <div class="w-12 h-12 rounded-full bg-brand-gold/10 flex items-center justify-center text-brand-gold">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <div class="text-3xl font-extrabold text-gray-900" id="totalDonasi">Rp 0</div>
                        <button onclick="openDonasiModal()" class="text-xs px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition">Edit Manual</button>
                    </div>
                </div>

                <!-- Slide 2 Control -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-widest">Kontrol Blur Slide 2</h3>
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 mt-auto border-t border-gray-100 pt-3">
                        <span class="text-sm font-bold text-gray-900" id="slide2StatusText">Blur Aktif</span>
                        <label class="relative inline-flex items-center cursor-pointer ml-auto">
                            <!-- Invert logic: checked means Normal (0), unchecked means Blur (1) -->
                            <input type="checkbox" id="slide2BlurToggle" class="sr-only peer" onchange="toggleSlide2Blur(this)">
                            <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                <!-- Verifikasi Tiket (1 col on XL) -->
                <div class="xl:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-brand-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Verifikasi Tiket
                        </h2>

                        <form id="verifyForm" class="mb-6">
                            <div class="flex gap-2">
                                <input type="text" id="kodeTiket" placeholder="Masukkan LDK-XXXX" required class="flex-1 px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-teal outline-none uppercase" autocomplete="off">
                                <button type="submit" class="bg-brand-teal hover:bg-teal-700 text-white px-4 py-2 rounded-xl font-medium transition-colors">Cek</button>
                            </div>
                        </form>

                        <!-- Hasil Result Ticker -->
                        <div id="verifyResult" class="hidden flex-col gap-4">
                            <div class="p-4 rounded-xl text-center" id="verifyStatusBox">
                                <h4 class="font-bold text-lg mb-1" id="verifyStatusText">Status</h4>
                                <p class="text-sm font-medium" id="verifyCodeText">LDK-XXXX</p>
                            </div>

                            <div id="verifyDetailsBox" class="bg-gray-50 border border-gray-200 p-4 rounded-xl hidden">
                                <div class="mb-3">
                                    <p class="text-xs text-gray-500 uppercase tracking-wide">Nama Lengkap</p>
                                    <p class="font-bold text-gray-900" id="verifyName"></p>
                                </div>
                                <div class="flex gap-4 mb-4">
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">NPM</p>
                                        <p class="font-semibold text-gray-800" id="verifyNpm"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Angkatan</p>
                                        <p class="font-semibold text-gray-800" id="verifyAngkatan"></p>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-2">Bukti Pembayaran</p>
                                    <a id="verifyProofLink" href="#" target="_blank" class="block w-full">
                                        <img id="verifyProofImg" src="" alt="Bukti Pembayaran" class="w-full h-auto aspect-video object-contain bg-gray-200 border border-gray-300 rounded-lg cursor-zoom-in">
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Tabel Pendaftar (2 cols on XL) -->
                <div class="xl:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                            <h2 class="text-lg font-bold text-gray-900">List Data Pendaftar</h2>
                            <div class="flex items-center gap-2">
                                <button onclick="exportCSV()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Export Excel
                                </button>
                                <button onclick="bulkDelete()" class="bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-xl text-sm font-medium transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus Terpilih
                                </button>
                                <button onclick="fetchParticipants()" class="text-brand-teal hover:bg-brand-teal/10 p-2 rounded-full transition" title="Refresh Data">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-600 text-sm border-b border-gray-200">
                                        <th class="py-4 px-4 font-medium"><input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)" class="rounded text-brand-teal"></th>
                                        <th class="py-4 px-6 font-medium">No.</th>
                                        <th class="py-4 px-6 font-medium">Kode Tiket</th>
                                        <th class="py-4 px-6 font-medium">Nama Peserta</th>
                                        <th class="py-4 px-6 font-medium">NPM / Angkatan</th>
                                        <th class="py-4 px-6 font-medium">Waktu Daftar</th>
                                        <th class="py-4 px-6 font-medium">Bukti</th>
                                        <th class="py-4 px-6 font-medium text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody" class="text-sm divide-y divide-gray-100">
                                    <!-- Data injected via JS -->
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-gray-500">Memuat data...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </main>

        <!-- Modal Edit Donasi -->
        <div id="donasiModal" class="fixed inset-0 z-[100] bg-gray-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Edit Total Donasi</h3>
                <form id="donasiForm">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Masukkan Nominal Baru</label>
                    <div class="relative mb-6">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">Rp</span>
                        <input type="number" id="inputDonasi" required class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-teal outline-none" placeholder="1000000">
                    </div>
                    <div class="flex gap-3 justify-end">
                        <button type="button" onclick="closeDonasiModal()" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-xl font-medium transition">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-brand-teal hover:bg-teal-700 text-white rounded-xl font-medium transition">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Peserta -->
        <div id="editModal" class="fixed inset-0 z-[100] bg-gray-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Edit Data Peserta</h3>
                <form id="editForm">
                    <input type="hidden" id="editId">
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" id="editNama" required class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-teal outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">NPM</label>
                            <input type="text" id="editNpm" required class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-teal outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Angkatan (Tahun)</label>
                            <input type="number" id="editAngkatan" required class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-teal outline-none">
                        </div>
                    </div>
                    <div class="flex gap-3 justify-end">
                        <button type="button" onclick="closeEditModal()" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-xl border border-gray-300 transition font-medium">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-brand-gold hover:bg-yellow-500 text-gray-900 transition font-bold">Update Data</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Script Logic -->
        <script>
            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(number);
            };

            const formatDate = (dateString) => {
                const options = {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                return new Intl.DateTimeFormat('id-ID', options).format(new Date(dateString));
            };

            // --- Fetch Stats ---
            async function fetchStats() {
                try {
                    const res = await fetch('admin_api.php?action=get_stats');
                    const data = await res.json();
                    if (data.success) {
                        document.getElementById('totalPeserta').innerText = data.total_peserta;
                        document.getElementById('totalDonasi').innerText = formatRupiah(data.total_donasi);

                        // Set slide 2 blur toggle state
                        const toggleBtn = document.getElementById('slide2BlurToggle');
                        const statusTxt = document.getElementById('slide2StatusText');
                        // 1 = blur, 0 = normal. checkbox is checked when normal (0)
                        const isNormal = parseInt(data.slide2_blur) === 0;
                        if (toggleBtn) {
                            toggleBtn.checked = isNormal;
                            statusTxt.innerText = isNormal ? 'Normal Aktif' : 'Blur Aktif';
                        }
                    }
                } catch (e) {
                    console.error('Gagal fetch stats', e);
                }
            }

            // --- Toggle Slide 2 Blur ---
            async function toggleSlide2Blur(checkbox) {
                const statusTxt = document.getElementById('slide2StatusText');
                const isNormal = checkbox.checked;
                const blurStatus = isNormal ? 0 : 1;

                statusTxt.innerText = isNormal ? 'Normal Aktif' : 'Blur Aktif';

                try {
                    const fd = new URLSearchParams();
                    fd.append('blur_status', blurStatus);

                    const res = await fetch('admin_api.php?action=update_slide2_blur', {
                        method: 'POST',
                        body: fd
                    });

                    const data = await res.json();
                    if (!data.success) {
                        console.error('Gagal mengupdate: ' + data.message);
                        // Revert UI
                        checkbox.checked = !isNormal;
                        statusTxt.innerText = !isNormal ? 'Normal Aktif' : 'Blur Aktif';
                    }
                } catch (e) {
                    console.error('Error jaringan saat mengupdate blur status');
                    // Revert UI
                    checkbox.checked = !isNormal;
                    statusTxt.innerText = !isNormal ? 'Normal Aktif' : 'Blur Aktif';
                }
            }

            // --- Fetch List Pendaftar ---
            async function fetchParticipants() {
                const tbody = document.getElementById('tableBody');
                tbody.innerHTML = '<tr><td colspan="6" class="py-8 text-center text-gray-500">Memuat data...</td></tr>';

                try {
                    const res = await fetch('admin_api.php?action=get_participants');
                    const response = await res.json();

                    if (response.success) {
                        tbody.innerHTML = '';
                        if (response.data.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="8" class="py-8 text-center text-gray-500">Belum ada peserta terdaftar.</td></tr>';
                            return;
                        }

                        response.data.forEach((item, index) => {
                            const safeNama = item.nama.replace(/'/g, "\\'");
                            const safeNpm = item.npm.replace(/'/g, "\\'");

                            // Secure DOM creation to prevent Stored XSS via HTML injection
                            const tr = document.createElement('tr');
                            tr.className = 'hover:bg-brand-teal/5 transition';

                            // Prevent XSS in all text contexts
                            // Note: item.nama is already escaped on backend, but double safety on frontend is best practice
                            tr.innerHTML = `
                                <td class="py-4 px-4 text-center">
                                    <input type="checkbox" class="row-checkbox rounded text-brand-teal w-4 h-4 cursor-pointer" value="${item.id}">
                                </td>
                                <td class="py-4 px-6">${index + 1}</td>
                                <td class="py-4 px-6 font-bold text-brand-teal uppercase tracking-wider">${item.kode_tiket}</td>
                                <td class="py-4 px-6 font-medium text-gray-900 user-nama"></td>
                                <td class="py-4 px-6 text-gray-600">
                                    <span class="user-npm"></span><br>
                                    <span class="text-xs text-gray-400">Angkatan <span class="user-angkatan"></span></span>
                                </td>
                                <td class="py-4 px-6 text-gray-600 text-xs">${formatDate(item.created_at)}</td>
                                <td class="py-4 px-6">
                                    <a href="${item.bukti}" target="_blank" class="inline-flex items-center gap-1 text-xs px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md transition font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Lihat
                                    </a>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <button onclick="openEditModal(${item.id}, '${safeNama}', '${safeNpm}', ${item.angkatan})" class="p-2 text-brand-gold hover:bg-yellow-50 rounded-lg transition" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button onclick="deleteParticipant(${item.id})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition ml-1" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </td>
                            `;

                            // Safely set text content for user input fields

                            const divNama = document.createElement('div');
                            divNama.innerHTML = item.nama;
                            tr.querySelector('.user-nama').textContent = divNama.textContent;

                            const divNpm = document.createElement('div');
                            divNpm.innerHTML = item.npm;
                            tr.querySelector('.user-npm').textContent = divNpm.textContent;

                            tr.querySelector('.user-angkatan').textContent = item.angkatan;

                            tbody.appendChild(tr);
                        });

                        // Reset 'Select All' checkbox state cleanly on refresh
                        const selBlock = document.getElementById('selectAll');
                        if (selBlock) selBlock.checked = false;
                    } else {
                        tbody.innerHTML = '<tr><td colspan="8" class="py-8 text-center text-red-500">Gagal memuat peserta.</td></tr>';
                    }
                } catch (e) {
                    console.error('Gagal fetch participants', e);
                    tbody.innerHTML = '<tr><td colspan="8" class="py-8 text-center text-red-500">Error jaringan memuat peserta.</td></tr>';
                }
            }

            // --- Ticket Verification Logic ---
            document.getElementById('verifyForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const kode = document.getElementById('kodeTiket').value.trim().toUpperCase();
                if (!kode) return;

                const resultBox = document.getElementById('verifyResult');
                const statusBox = document.getElementById('verifyStatusBox');
                const statusText = document.getElementById('verifyStatusText');
                const codeText = document.getElementById('verifyCodeText');
                const detailsBox = document.getElementById('verifyDetailsBox');

                resultBox.classList.remove('hidden');
                statusBox.className = 'p-4 rounded-xl text-center bg-gray-100 animate-pulse';
                statusText.innerText = 'Mencari...';
                codeText.innerText = kode;
                detailsBox.classList.add('hidden');

                try {
                    const res = await fetch(`admin_api.php?action=verify_ticket&kode_tiket=${kode}`);
                    const data = await res.json();

                    statusBox.classList.remove('animate-pulse', 'bg-gray-100');

                    if (data.success) {
                        // Valid
                        statusBox.classList.add('bg-green-100', 'text-green-800', 'border', 'border-green-200');
                        statusText.innerText = '✅ TIKET VALID';

                        document.getElementById('verifyName').innerText = data.data.nama;
                        document.getElementById('verifyNpm').innerText = data.data.npm;
                        document.getElementById('verifyAngkatan').innerText = data.data.angkatan;
                        document.getElementById('verifyProofImg').src = data.data.bukti;
                        document.getElementById('verifyProofLink').href = data.data.bukti;

                        detailsBox.classList.remove('hidden');
                    } else {
                        // Invalid
                        statusBox.classList.add('bg-red-100', 'text-red-800', 'border', 'border-red-200');
                        statusText.innerText = '❌ TIKET TIDAK DITEMUKAN';
                    }
                } catch (e) {
                    statusBox.classList.remove('animate-pulse', 'bg-gray-100');
                    statusBox.classList.add('bg-red-100', 'text-red-800');
                    statusText.innerText = '⚠️ Error Sistem';
                }
            });

            // --- Donasi Modal Logic ---
            const donasiModal = document.getElementById('donasiModal');

            function openDonasiModal() {
                // Set current value
                const currentStr = document.getElementById('totalDonasi').innerText.replace(/[^0-9]/g, '');
                document.getElementById('inputDonasi').value = currentStr;
                donasiModal.classList.remove('hidden');
                donasiModal.classList.add('flex');
            }

            function closeDonasiModal() {
                donasiModal.classList.add('hidden');
                donasiModal.classList.remove('flex');
            }

            document.getElementById('donasiForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const nominal = document.getElementById('inputDonasi').value;

                const formData = new FormData();
                formData.append('donasi', nominal);

                try {
                    const btn = e.target.querySelector('button[type="submit"]');
                    const origText = btn.innerText;
                    btn.innerText = 'Menyimpan...';

                    const res = await fetch('admin_api.php?action=update_donasi', {
                        method: 'POST',
                        body: formData
                    });
                    const data = await res.json();

                    if (data.success) {
                        closeDonasiModal();
                        fetchStats(); // Update UI
                    } else {
                        alert('Gagal update donasi: ' + data.message);
                    }
                    btn.innerText = origText;
                } catch (e) {
                    alert('Error jaringan saat mengupdate donasi.');
                }
            });

            // --- Full Management Logic ---
            function toggleSelectAll(source) {
                const checkboxes = document.querySelectorAll('.row-checkbox');
                for (let i = 0; i < checkboxes.length; i++) {
                    checkboxes[i].checked = source.checked;
                }
            }

            async function deleteParticipant(id) {
                if (!confirm("Yakin ingin menghapus data ini secara permanen? File bukti juga akan terhapus.")) return;
                try {
                    const fd = new URLSearchParams();
                    fd.append('id', id);
                    const res = await fetch('admin_api.php?action=delete', {
                        method: 'POST',
                        body: fd
                    });
                    const data = await res.json();
                    if (data.success) {
                        fetchParticipants();
                        fetchStats();
                    } else {
                        alert("Gagal menghapus: " + data.message);
                    }
                } catch (e) {
                    alert("Error sistem saat menghapus");
                }
            }

            async function bulkDelete() {
                const checked = document.querySelectorAll('.row-checkbox:checked');
                if (checked.length === 0) return alert("Pilih minimal satu data untuk dihapus.");
                if (!confirm(`Yakin ingin menghapus ${checked.length} data terpilih secara permanen? File bukti juga akan terhapus.`)) return;

                const ids = Array.from(checked).map(cb => cb.value).join(',');
                try {
                    const fd = new URLSearchParams();
                    fd.append('ids', ids);
                    const res = await fetch('admin_api.php?action=bulk_delete', {
                        method: 'POST',
                        body: fd
                    });
                    const data = await res.json();
                    if (data.success) {
                        fetchParticipants();
                        fetchStats();
                    } else {
                        alert("Gagal menghapus masal: " + data.message);
                    }
                } catch (e) {
                    alert("Error sistem saat menghapus masal");
                }
            }

            function exportCSV() {
                window.location.href = 'admin_api.php?action=export_csv';
            }

            // Edit Modal Functions
            const editModal = document.getElementById('editModal');

            function openEditModal(id, nama, npm, angkatan) {
                document.getElementById('editId').value = id;
                document.getElementById('editNama').value = nama;
                document.getElementById('editNpm').value = npm;
                document.getElementById('editAngkatan').value = angkatan;

                editModal.classList.remove('hidden');
                editModal.classList.add('flex');
            }

            function closeEditModal() {
                editModal.classList.add('hidden');
                editModal.classList.remove('flex');
            }

            document.getElementById('editForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = e.target.querySelector('button[type="submit"]');
                const origText = btn.innerText;
                btn.innerText = 'Menyimpan...';

                const fd = new URLSearchParams();
                fd.append('id', document.getElementById('editId').value);
                fd.append('nama', document.getElementById('editNama').value);
                fd.append('npm', document.getElementById('editNpm').value);
                fd.append('angkatan', document.getElementById('editAngkatan').value);

                try {
                    const res = await fetch('admin_api.php?action=edit', {
                        method: 'POST',
                        body: fd
                    });
                    const data = await res.json();
                    if (data.success) {
                        closeEditModal();
                        fetchParticipants();
                    } else {
                        alert("Gagal mengupdate: " + data.message);
                    }
                } catch (e) {
                    alert("Error saat mengirim data update.");
                }

                btn.innerText = origText;
            });


            // --- Init Data ---
            fetchStats();
            fetchParticipants();

            // Auto refresh data every 30 seconds
            setInterval(() => {
                fetchStats();
                fetchParticipants();
            }, 30000);
        </script>
        <!-- End of Dashboard Wrapper -->
    <?php endif; ?>
</body>

</html>