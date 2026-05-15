<?php

declare(strict_types=1);

class AdminController extends Controller
{
    private $dashboardModel;

    public function __construct()
    {
        $this->dashboardModel = $this->model('Dashboard');
    }

    public function dashboard(): void
    {
        // Cek akses
        $this->requireRole('admin');

        // Ambil data
        $summary = $this->dashboardModel->adminSummary();

        // Tampilkan halaman
        $this->view('admin/dashboard', [
            'title' => 'Dashboard Admin',
            'activeMenu' => 'dashboard',
            'user' => Session::user(),
            'dashboard' => $summary,
            'totalBarang' => $summary['total_barang'],
            'totalTransaksiHariIni' => $summary['total_transaksi_hari_ini'],
            'totalPenjualanHariIni' => $summary['penjualan_hari_ini'],
            'stokMenipis' => $summary['stok_menipis'],
            'transaksiTerbaru' => $summary['transaksi_terbaru'],
        ]);
    }
}