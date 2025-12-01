<?php
require_once __DIR__ . '/../models/Owner.php';

// Dashboard load
$pemasukan = Owner::pemasukanBulanan() ?? 0;
$pengeluaran = Owner::pengeluaranBulanan() ?? 0;
$booking = Owner::bookingBulanan() ?? 0;
$kerusakan = Owner::kerusakanBulanan() ?? 0;
// LAPORAN KEUANGAN
$laporanKeuangan = Owner::getLaporanKeuangan();
$totalPemasukan = Owner::totalPemasukanKeseluruhan() ?? 0;
$totalPengeluaran = Owner::totalPengeluaranKeseluruhan() ?? 0;
$saldo = $totalPemasukan - $totalPengeluaran;
// LAPORAN BOOKING
$laporanBooking = Owner::getLaporanBooking();
$totalBookingKeseluruhan = Owner::totalBooking();
// LAPORAN KERUSAKAN
$laporanKerusakan = Owner::getLaporanKerusakan();
$totalKerusakanSemua = Owner::totalKerusakan();
// GRAFIK PEMASUKAN
$grafikPemasukan = Owner::grafikPemasukan();

// GRAFIK PENGELUARAN
$grafikPengeluaran = Owner::grafikPengeluaran();

// GRAFIK BOOKING
$grafikBooking = Owner::grafikBooking();
// GRAFIK KERUSAKAN
$grafikKerusakan = Owner::grafikKerusakan();
