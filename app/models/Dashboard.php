<?php

declare(strict_types=1);

class Dashboard extends Model
{
    public function adminSummary(): array
    {
        // Data ringkasan admin
        return [
            'total_barang' => $this->countTotalBarang(),
            'total_transaksi_hari_ini' => $this->countTransaksiHariIni(),
            'penjualan_hari_ini' => $this->sumPenjualanHariIni(),
            'stok_menipis' => $this->countStokMenipis(),
            'transaksi_terbaru' => $this->getTransaksiTerbaru(),
        ];
    }

    public function kasirSummary(int $userId): array
    {
        // Data ringkasan kasir login
        return [
            'total_transaksi_hari_ini' => $this->countTransaksiHariIniByUser($userId),
            'penjualan_hari_ini' => $this->sumPenjualanHariIniByUser($userId),
            'total_item_hari_ini' => $this->sumItemHariIniByUser($userId),
            'transaksi_terbaru' => $this->getTransaksiTerbaruByUser($userId),
        ];
    }

    private function countTotalBarang(): int
    {
        $sql = "
            SELECT COUNT(id)
            FROM barang
        ";

        return $this->countRows($sql);
    }

    private function countTransaksiHariIni(): int
    {
        $sql = "
            SELECT COUNT(id)
            FROM transaksi
            WHERE DATE(tanggal) = CURDATE()
        ";

        return $this->countRows($sql);
    }

    private function sumPenjualanHariIni(): float
    {
        $sql = "
            SELECT COALESCE(SUM(total_jual), 0)
            FROM transaksi
            WHERE DATE(tanggal) = CURDATE()
        ";

        return (float) $this->query($sql)->fetchColumn();
    }

    private function countStokMenipis(): int
    {
        $sql = "
            SELECT COUNT(id)
            FROM barang
            WHERE status = 'aktif'
              AND stok <= stok_minimum
        ";

        return $this->countRows($sql);
    }

    private function getTransaksiTerbaru(int $limit = 5): array
    {
        // Ambil kolom yang dipakai aja
        $sql = "
            SELECT 
                t.id,
                t.kode_transaksi,
                t.tanggal,
                t.total_jual,
                t.metode_bayar,
                u.username AS kasir
            FROM transaksi t
            INNER JOIN users u ON u.id = t.id_user
            ORDER BY t.tanggal DESC
            LIMIT {$limit}
        ";

        return $this->fetchAll($sql);
    }

    private function countTransaksiHariIniByUser(int $userId): int
    {
        $sql = "
            SELECT COUNT(id)
            FROM transaksi
            WHERE id_user = :user_id
              AND DATE(tanggal) = CURDATE()
        ";

        return $this->countRows($sql, [
            'user_id' => $userId,
        ]);
    }

    private function sumPenjualanHariIniByUser(int $userId): float
    {
        $sql = "
            SELECT COALESCE(SUM(total_jual), 0)
            FROM transaksi
            WHERE id_user = :user_id
              AND DATE(tanggal) = CURDATE()
        ";

        return (float) $this->query($sql, [
            'user_id' => $userId,
        ])->fetchColumn();
    }

    private function sumItemHariIniByUser(int $userId): int
    {
        $sql = "
            SELECT COALESCE(SUM(dt.qty), 0)
            FROM detail_transaksi dt
            INNER JOIN transaksi t ON t.id = dt.id_transaksi
            WHERE t.id_user = :user_id
              AND DATE(t.tanggal) = CURDATE()
        ";

        return (int) $this->query($sql, [
            'user_id' => $userId,
        ])->fetchColumn();
    }

    private function getTransaksiTerbaruByUser(int $userId, int $limit = 5): array
    {
        $sql = "
            SELECT 
                id,
                kode_transaksi,
                tanggal,
                total_jual,
                metode_bayar
            FROM transaksi
            WHERE id_user = :user_id
            ORDER BY tanggal DESC
            LIMIT {$limit}
        ";

        return $this->fetchAll($sql, [
            'user_id' => $userId,
        ]);
    }
}