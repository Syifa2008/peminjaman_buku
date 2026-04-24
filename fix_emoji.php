<?php
// Fix emoji issues in dashboard
$file = 'resources/views/siswa/dashboard.blade.php';
$content = file_get_contents($file);

// Replace problematic emoji with text alternatives
$replacements = [
    'Halo, {{ auth()->user()->name }}! ?' => 'Halo, {{ auth()->user()->name }}! ?',
    '<span class="text-xl">?</span>' => '<span class="text-xl">?</span>',
    '<span class="text-xl">?</span>' => '<span class="text-xl">?</span>',
    '<span class="text-xl">?</span>' => '<span class="text-xl">?</span>',
    '? Peminjaman Aktif' => '? Peminjaman Aktif',
    '? Total Peminjaman' => '? Total Peminjaman',
    '? Buku Dikembalikan' => '? Buku Dikembalikan',
    '? Peminjaman Aktif' => '? Peminjaman Aktif',
    '? Riwayat Peminjaman' => '? Riwayat Peminjaman',
    '<span class="text-xl text-gray-400">?</span>' => '<span class="text-xl text-gray-400">?</span>',
];

foreach ($replacements as $from => $to) {
    $content = str_replace($from, $to, $content);
}

file_put_contents($file, $content);
echo "Emoji fixed successfully!";
?>
