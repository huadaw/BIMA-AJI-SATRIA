<?php

/**
 * Rental Helper
 * 
 * File helper untuk fungsi-fungsi perhitungan dan utility
 * pada sistem rental mobil
 */

/**
 * Hitung denda keterlambatan
 * Denda: Rp 50.000 per hari keterlambatan
 * 
 * @param string $tanggal_kembali_dijadwal Format: Y-m-d H:i:s
 * @param string $tanggal_kembali_real Format: Y-m-d H:i:s
 * @return float Nilai denda dalam Rupiah
 */
function hitungDenda($tanggal_kembali_dijadwal, $tanggal_kembali_real)
{
    // Jika belum dikembalikan (tanggal_kembali_real kosong)
    if (empty($tanggal_kembali_real)) {
        return 0;
    }
    
    try {
        $kembali_dijadwal = new DateTime($tanggal_kembali_dijadwal);
        $kembali_real = new DateTime($tanggal_kembali_real);
        
        // Hitung selisih hari
        $interval = $kembali_dijadwal->diff($kembali_real);
        $hari_telat = $interval->days;
        
        // Jika telat, hitung denda
        if ($kembali_real > $kembali_dijadwal) {
            return $hari_telat * 50000;
        }
        
        return 0;
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Hitung total pembayaran sewa
 * Total = (lama_sewa x harga_per_hari) + denda
 * 
 * @param int $lama_sewa Dalam hari
 * @param float $harga_sewa_per_hari
 * @param float $denda
 * @return float
 */
function hitungTotalSewa($lama_sewa, $harga_sewa_per_hari, $denda = 0)
{
    $total_sewa = $lama_sewa * $harga_sewa_per_hari;
    return $total_sewa + $denda;
}

/**
 * Hitung lama sewa dalam hari
 * 
 * @param string $tanggal_sewa Format: Y-m-d atau Y-m-d H:i:s
 * @param string $tanggal_kembali Format: Y-m-d atau Y-m-d H:i:s
 * @return int Lama sewa dalam hari
 */
function hitungLamaSewa($tanggal_sewa, $tanggal_kembali)
{
    try {
        $sewa = new DateTime($tanggal_sewa);
        $kembali = new DateTime($tanggal_kembali);
        $interval = $sewa->diff($kembali);
        
        // Jika sama hari dihitung 1 hari
        if ($interval->days == 0) {
            return 1;
        }
        
        return $interval->days;
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Format rupiah
 * Mengkonversi angka menjadi format Rupiah (Rp X.XXX.XXX)
 * 
 * @param float|int $nominal
 * @param bool $withPrefix Default true (tampilkan "Rp ")
 * @return string Format rupiah
 */
function formatRupiah($nominal, $withPrefix = true)
{
    $prefix = $withPrefix ? 'Rp ' : '';
    return $prefix . number_format((float)$nominal, 0, ',', '.');
}

/**
 * Format tanggal ke format Indonesia
 * 
 * @param string $tanggal Format: Y-m-d atau Y-m-d H:i:s
 * @param bool $withTime Tampilkan jam? Default false
 * @return string Tanggal format: d M Y atau d M Y H:i
 */
function formatTanggal($tanggal, $withTime = false)
{
    try {
        $date = new DateTime($tanggal);
        
        $bulan = [
            'January' => 'Jan',
            'February' => 'Feb',
            'March' => 'Mar',
            'April' => 'Apr',
            'May' => 'Mei',
            'June' => 'Jun',
            'July' => 'Jul',
            'August' => 'Agu',
            'September' => 'Sep',
            'October' => 'Okt',
            'November' => 'Nov',
            'December' => 'Des'
        ];
        
        $format = $withTime ? 'd M Y H:i' : 'd M Y';
        $hasil = $date->format($format);
        
        // Replace nama bulan Inggris ke Indonesia
        foreach ($bulan as $en => $id) {
            $hasil = str_replace($en, $id, $hasil);
        }
        
        return $hasil;
    } catch (Exception $e) {
        return $tanggal;
    }
}

/**
 * Cek apakah tanggal kembali terlambat
 * 
 * @param string $tanggal_kembali_dijadwal
 * @param string $tanggal_kembali_real
 * @return bool true jika terlambat
 */
function isTerlambat($tanggal_kembali_dijadwal, $tanggal_kembali_real)
{
    if (empty($tanggal_kembali_real)) {
        return false;
    }
    
    try {
        $dijadwal = new DateTime($tanggal_kembali_dijadwal);
        $real = new DateTime($tanggal_kembali_real);
        return $real > $dijadwal;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Convert array to object
 * 
 * @param array $array
 * @return object
 */
function arrayToObject($array)
{
    return json_decode(json_encode((array)$array), false);
}

/**
 * Get status badge color
 * Return Bootstrap color class untuk status
 * 
 * @param string $status
 * @return string Bootstrap class
 */
function getStatusBadgeClass($status)
{
    $badges = [
        'Tersedia'     => 'badge-success',    // Green
        'Disewa'       => 'badge-warning',    // Orange
        'Maintenance'  => 'badge-danger',     // Red
        'Proses'       => 'badge-info',       // Blue
        'Dikembalikan' => 'badge-success',    // Green
        'Dibatalkan'   => 'badge-secondary',  // Gray
    ];
    
    return $badges[$status] ?? 'badge-light';
}

/**
 * Get status text (label) untuk transaksi
 * 
 * @param string $status
 * @return string
 */
function getStatusLabel($status)
{
    $labels = [
        'Tersedia'     => 'Tersedia',
        'Disewa'       => 'Sedang Disewa',
        'Maintenance'  => 'Maintenance',
        'Proses'       => 'Proses Sewa',
        'Dikembalikan' => 'Sudah Dikembalikan',
        'Dibatalkan'   => 'Dibatalkan',
    ];
    
    return $labels[$status] ?? $status;
}

/**
 * Generate nomor referensi transaksi
 * Format: TXN-YYYYMMDDHHMMSS-RANDOM
 * 
 * @return string
 */
function generateNoReferensi()
{
    $timestamp = date('YmdHis');
    $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
    return 'TXN-' . $timestamp . '-' . $random;
}

/**
 * Cek apakah string alamat valid (minimal mengandung karakter)
 * 
 * @param string $alamat
 * @return bool
 */
function isValidAlamat($alamat)
{
    return !empty($alamat) && strlen($alamat) >= 5;
}

/**
 * Get selisih waktu dalam format human readable
 * Misal: "2 hari yang lalu", "1 jam yang lalu"
 * 
 * @param string $datetime Format: Y-m-d H:i:s
 * @return string
 */
function getSelisihWaktu($datetime)
{
    try {
        $now = new DateTime();
        $date = new DateTime($datetime);
        $interval = $now->diff($date);
        
        if ($interval->y > 0) {
            return $interval->y . ' tahun yang lalu';
        } elseif ($interval->m > 0) {
            return $interval->m . ' bulan yang lalu';
        } elseif ($interval->d > 0) {
            return $interval->d . ' hari yang lalu';
        } elseif ($interval->h > 0) {
            return $interval->h . ' jam yang lalu';
        } elseif ($interval->i > 0) {
            return $interval->i . ' menit yang lalu';
        } else {
            return 'baru saja';
        }
    } catch (Exception $e) {
        return $datetime;
    }
}
