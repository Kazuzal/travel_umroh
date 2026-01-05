<?php
require_once "config.php";

$kelas = mysqli_real_escape_string($koneksi, $_GET['kelas_seat']);

$query = mysqli_query($koneksi, "
    SELECT 
        p.pesawat_id,
        p.maskapai,
        p.waktu_berangkat,
        p.waktu_pulang,
        COUNT(s.seat_id) AS jumlah_kursi
    FROM pesawat p
    JOIN seat_pesawat s ON s.pesawat_id = p.pesawat_id
    WHERE s.kelas_seat = '$kelas'
    GROUP BY p.pesawat_id
");

if (!$query || mysqli_num_rows($query) == 0) {
    echo "<option value=''>Tidak ada pesawat</option>";
    exit;
}

echo "<option value=''>-- Pilih Pesawat --</option>";

while ($p = mysqli_fetch_assoc($query)) {
    echo "<option 
        value='{$p['pesawat_id']}'
        data-kursi='{$p['jumlah_kursi']}'
        data-berangkat='{$p['waktu_berangkat']}'
        data-pulang='{$p['waktu_pulang']}'>
        {$p['maskapai']}
    </option>";
}
