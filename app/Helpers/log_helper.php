<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Dashboard Owner',

            // Pendapatan Hari Ini
            'pendapatan_hari_ini' => $db->table('transactions')
                ->select('COALESCE(SUM(total), 0) as total')
                ->where('DATE(transaction_date)', date('Y-m-d'))
                ->get()->getRow('total'),

            // Total Member Aktif
            'total_member_aktif' => $db->table('members')->countAll(),

            // Membership Expired Soon (30 hari ke depan)
            'membership_expired_soon' => $db->table('member_subscriptions')
                ->where('status', 'active')
                ->where('end_date >=', date('Y-m-d'))
                ->where('end_date <=', date('Y-m-d', strtotime('+30 days')))
                ->countAllResults(),

            // Penjualan Suplemen Hari Ini
            'penjualan_suplemen_hari_ini' => $db->table('transaction_details')
                ->join('transactions', 'transactions.id = transaction_details.transaction_id')
                ->where('DATE(transactions.transaction_date)', date('Y-m-d'))
                ->where('transaction_details.product_id IS NOT NULL')
                ->select('COALESCE(SUM(transaction_details.subtotal), 0) as total')
                ->get()->getRow('total'),

            // Total Transaksi Hari Ini
            'transaksi_hari_ini' => $db->table('transactions')
                ->where('DATE(transaction_date)', date('Y-m-d'))
                ->countAllResults(),

            // Pendapatan 6 Bulan Terakhir
            'monthly_revenue' => $this->getMonthlyRevenue($db),

            // Member Hampir Expired
            'expired_members' => $db->table('member_subscriptions')
                ->join('members', 'members.id = member_subscriptions.member_id')
                ->where('member_subscriptions.status', 'active')
                ->where('member_subscriptions.end_date >=', date('Y-m-d'))
                ->where('member_subscriptions.end_date <=', date('Y-m-d', strtotime('+30 days')))
                ->select('members.nama, members.phone as telpon, member_subscriptions.end_date as expired')
                ->orderBy('member_subscriptions.end_date', 'ASC')
                ->limit(5)
                ->get()->getResultArray()
        ];

        return view('owner/dashboard', $data);
    }

    private function getMonthlyRevenue($db)
    {
        $result = $db->table('transactions')
            ->select("
                DATE_FORMAT(transaction_date, '%b') as bulan, 
                COALESCE(SUM(total), 0) as revenue,
                MIN(transaction_date) as min_date
            ")
            ->where('transaction_date >=', date('Y-m-d', strtotime('-6 months')))
            ->groupBy('bulan')
            ->orderBy('min_date', 'ASC')
            ->get()->getResultArray();

        $data = array_fill(0, 6, 0);
        $months = ['Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar'];

        foreach ($result as $row) {
            $index = array_search($row['bulan'], $months);
            if ($index !== false) {
                $data[$index] = (int)$row['revenue'];
            }
        }

        return $data;
    }

    // ==================== LAPORAN ====================
    public function laporanPendapatan()
    {
        $db = \Config\Database::connect();
        $start = $this->request->getGet('start_date') ?? date('Y-m-01');
        $end   = $this->request->getGet('end_date') ?? date('Y-m-d');

        $data = [
            'title'      => 'Laporan Pendapatan',
            'start_date' => $start,
            'end_date'   => $end,

            'daily_revenue' => $db->table('transactions')
                ->select("DATE(transaction_date) as tanggal, COALESCE(SUM(total), 0) as revenue")
                ->where('transaction_date >=', $start)
                ->where('transaction_date <=', $end)
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get()->getResultArray(),

            'transactions' => $db->table('transactions')
                ->select('transactions.*, members.nama as nama_pembeli, users.username as nama_kasir')
                ->join('members', 'members.id = transactions.member_id', 'left')
                ->join('users', 'users.id = transactions.cashier_id', 'left')
                ->where('transactions.transaction_date >=', $start)
                ->where('transactions.transaction_date <=', $end . ' 23:59:59')
                ->orderBy('transactions.transaction_date', 'DESC')
                ->get()->getResultArray()
        ];

        return view('owner/laporan_pendapatan/index', $data);
    }

    public function laporanMembership()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Laporan Membership',

            'total_member' => $db->table('members')->countAll(),
            'member_aktif' => $db->table('member_subscriptions')
                ->where('status', 'active')
                ->countAllResults(),
            'expired_soon' => $db->table('member_subscriptions')
                ->where('status', 'active')
                ->where('end_date >=', date('Y-m-d'))
                ->where('end_date <=', date('Y-m-d', strtotime('+30 days')))
                ->countAllResults(),
            'member_baru_bulan_ini' => $db->table('members')
                ->where('MONTH(join_date)', date('m'))
                ->where('YEAR(join_date)', date('Y'))
                ->countAllResults(),

            'memberships' => $db->table('member_subscriptions')
                ->join('members', 'members.id = member_subscriptions.member_id')
                ->join('membership_packages', 'membership_packages.id = member_subscriptions.package_id', 'left')
                ->select('members.nama, members.phone, members.join_date as tanggal_daftar, 
                          member_subscriptions.start_date, member_subscriptions.end_date, 
                          member_subscriptions.status, membership_packages.package_name')
                ->orderBy('member_subscriptions.end_date', 'ASC')
                ->get()->getResultArray()
        ];

        return view('owner/laporan_membership/index', $data);
    }

    public function laporanSuplemen()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Laporan Penjualan Suplemen',

            'penjualan_hari_ini' => $db->table('transaction_details')
                ->join('transactions', 'transactions.id = transaction_details.transaction_id')
                ->where('DATE(transactions.transaction_date)', date('Y-m-d'))
                ->where('transaction_details.product_id IS NOT NULL')
                ->select('COALESCE(SUM(transaction_details.subtotal), 0) as total')
                ->get()->getRow('total'),

            'penjualan_bulan_ini' => $db->table('transaction_details')
                ->join('transactions', 'transactions.id = transaction_details.transaction_id')
                ->where('MONTH(transactions.transaction_date)', date('m'))
                ->where('YEAR(transactions.transaction_date)', date('Y'))
                ->where('transaction_details.product_id IS NOT NULL')
                ->select('COALESCE(SUM(transaction_details.subtotal), 0) as total')
                ->get()->getRow('total'),

            'transaksi_suplemen_hari_ini' => $db->table('transaction_details')
                ->join('transactions', 'transactions.id = transaction_details.transaction_id')
                ->where('DATE(transactions.transaction_date)', date('Y-m-d'))
                ->where('transaction_details.product_id IS NOT NULL')
                ->countAllResults(),

            'produk_terlaris' => $db->table('transaction_details')
                ->join('products', 'products.id = transaction_details.product_id')
                ->select('products.product_name, SUM(transaction_details.quantity) as total_qty')
                ->groupBy('products.id')
                ->orderBy('total_qty', 'DESC')
                ->limit(1)
                ->get()->getRow(),

            'stok_rendah' => $db->table('products')
                ->where('stock <', 10)
                ->where('is_active', 1)
                ->countAllResults(),

            'transactions' => $db->table('transaction_details')
                ->join('transactions', 'transactions.id = transaction_details.transaction_id')
                ->join('products', 'products.id = transaction_details.product_id')
                ->join('members', 'members.id = transactions.member_id', 'left')
                ->join('users', 'users.id = transactions.cashier_id', 'left')
                ->select('transactions.invoice_number, transactions.transaction_date, 
                          products.product_name, transaction_details.quantity, 
                          transaction_details.unit_price, transaction_details.subtotal,
                          users.username as kasir, members.nama as pembeli')
                ->where('transaction_details.product_id IS NOT NULL')
                ->orderBy('transactions.transaction_date', 'DESC')
                ->get()->getResultArray()
        ];

        return view('owner/laporan_suplemen/index', $data);
    }

    public function logAktifitas()
    {
        $db = \Config\Database::connect();

        $data = [
            'title' => 'Log Aktivitas',
            'logs'  => $db->table('activity_logs')
                       ->join('users', 'users.id = activity_logs.user_id', 'left')
                       ->select('activity_logs.*, users.username, users.role')
                       ->orderBy('activity_logs.created_at', 'DESC')
                       ->limit(100)
                       ->get()->getResultArray()
        ];

        return view('owner/log_aktifitas/index', $data);
    }

    public function profil()
    {
        $data['title'] = 'Pengaturan Profil';
        return view('owner/profil/index', $data);
    }
}