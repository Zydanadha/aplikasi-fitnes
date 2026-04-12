<?php

namespace App\Controllers\Kasir;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();

        if (!session()->get('logged_in') || session()->get('role') !== 'kasir') {
            return redirect()->to('/login')->with('error', 'Akses hanya untuk Kasir!');
        }
    }

    // ===================== HOME / POS TRANSAKSI =====================
    public function home()
    {
        $data = [
            'title'     => 'Kasir - Transaksi Baru',
            'packages'  => $this->db->table('membership_packages')
                            ->where('is_active', 1)
                            ->get()->getResultArray(),
            'products'  => $this->db->table('products')
                            ->where('is_active', 1)
                            ->get()->getResultArray(),
            'members'   => $this->db->table('members')
                            ->select('id, member_code, nama')
                            ->orderBy('nama')
                            ->get()->getResultArray(),
        ];

        return view('kasir/Home/index', $data);
    }

    // ===================== DASHBOARD STATISTIK =====================
    public function index()
    {
        $data = [
            'title'                  => 'Dashboard Kasir',
            'totalTransaksiHariIni'  => $this->db->table('transactions')
                ->where('DATE(transaction_date)', date('Y-m-d'))->countAllResults(),

            'omzetHariIni' => $this->db->table('transactions')
                ->select('COALESCE(SUM(total), 0) as omzet')
                ->where('DATE(transaction_date)', date('Y-m-d'))
                ->get()->getRow('omzet'),

            'totalMember'     => $this->db->table('members')->countAllResults(),
            'newMembersToday' => $this->db->table('members')
                ->where('DATE(join_date)', date('Y-m-d'))
                ->countAllResults(),

            'recentTransactions' => $this->db->table('transactions')
                ->select('transactions.*, members.nama as member_name')
                ->join('members', 'members.id = transactions.member_id', 'left')
                ->where('DATE(transaction_date)', date('Y-m-d'))
                ->orderBy('transactions.transaction_date', 'DESC')
                ->limit(5)
                ->get()->getResultArray(),
        ];

        return view('kasir/dashboard', $data);
    }

// ===================== LIST MEMBER (untuk dropdown kasir) =====================
public function member()
{
    $data = [
        'title'   => 'Data Member',
        'members' => $this->db->table('members')
                    ->select('id, member_code, nama, phone, email, gender, join_date, expiry_date, is_active')
                    ->orderBy('nama', 'ASC')
                    ->get()->getResultArray()
    ];

    return view('kasir/Member/index', $data);
}
    // ===================== TAMBAH MEMBER =====================
    public function memberNew()
    {
        return view('kasir/Member/new');
    }

    public function memberCreate()
    {
        $kodeMember = 'MBR-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        $data = [
            'member_code' => $kodeMember,
            'nama'        => trim($this->request->getPost('nama')),
            'phone'       => trim($this->request->getPost('phone')),
            'email'       => trim($this->request->getPost('email') ?? ''),
            'gender'      => $this->request->getPost('gender'),
            'join_date'   => date('Y-m-d'),
            'created_at'  => date('Y-m-d H:i:s')
        ];

        $this->db->table('members')->insert($data);

        return redirect()->to('/kasir/member')
                         ->with('success', '✅ Member berhasil ditambahkan!');
    }
   // ===================== HISTORY TRANSAKSI =====================
// ===================== HISTORY TRANSAKSI =====================
public function history()
{
    $sql = "
        SELECT 
            t.id,
            t.invoice_number,
            t.total,
            t.payment_method,
            t.transaction_date,
            COALESCE(m.nama, 'Non Member') as member_name,
            COALESCE(p.product_name, mp.package_name) as item_name,
            CASE 
                WHEN td.package_id IS NOT NULL THEN 'membership'
                WHEN td.product_id IS NOT NULL THEN 'suplemen'
                ELSE 'lainnya'
            END as item_type,
            mp.duration_days,
            mp.duration_months,
            ms.end_date
        FROM transactions t
        LEFT JOIN members m ON m.id = t.member_id
        LEFT JOIN transaction_details td ON td.transaction_id = t.id
        LEFT JOIN products p ON p.id = td.product_id
        LEFT JOIN membership_packages mp ON mp.id = td.package_id
        LEFT JOIN member_subscriptions ms ON ms.transaction_id = t.id
        ORDER BY t.transaction_date DESC
    ";

    $transactions = $this->db->query($sql)->getResultArray();

    $data = [
        'title'        => 'Transaction History',
        'transactions' => $transactions
    ];

    return view('kasir/History/history', $data);
}
    public function success()
    {
        $invoice = $this->request->getGet('invoice');
        
        if (!$invoice) {
            return redirect()->to('/kasir')->with('error', 'Invoice tidak ditemukan');
        }

        $transaksi = $this->db->table('transactions')
                            ->where('invoice_number', $invoice)
                            ->get()->getRowArray();

        if (!$transaksi) {
            return redirect()->to('/kasir')->with('error', 'Transaksi tidak ditemukan');
        }

        // Query yang sudah diperbaiki
        $items = $this->db->query("
            SELECT td.*,
                   COALESCE(p.product_name, mp.package_name) as item_name,
                   CASE 
                       WHEN td.package_id IS NOT NULL THEN 'membership'
                       ELSE 'suplemen'
                   END as type
            FROM transaction_details td
            LEFT JOIN products p ON p.id = td.product_id
            LEFT JOIN membership_packages mp ON mp.id = td.package_id
            WHERE td.transaction_id = ?
        ", [$transaksi['id']])->getResultArray();

        $data = [
            'order_id'      => $invoice,
            'tanggal'       => date('d M Y | H:i', strtotime($transaksi['transaction_date'] ?? 'now')),
            'customer_name' => $transaksi['member_id'] 
                                ? 'Member' 
                                : 'Umum / Non Member',
            'total'         => $transaksi['total'] ?? 0,
            'items'         => $items
        ];

        return view('kasir/Home/success', $data);
    }
        // ===================== PROSES BAYAR (diperbaiki) =====================
public function prosesBayar()
{
    $json = $this->request->getBody();
    $data = json_decode($json, true);

    if (empty($data['cart'])) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Keranjang kosong']);
    }

    $customerId = $data['customer_id'] ?? null;   // member_id
    $total      = (float)$data['total_amount'];
    $paid       = (float)$data['paid_amount'];

    $invoice_number = 'INV-' . date('YmdHis') . rand(100, 999);

    // Simpan Transaksi Utama
    $transaksi = [
        'invoice_number'   => $invoice_number,
        'cashier_id'       => session()->get('user_id'),
        'member_id'        => $customerId,
        'total'            => $total,
        'payment_method'   => 'cash',
        'cash_received'    => $paid,
        'change_amount'    => $paid - $total,
        'transaction_date' => date('Y-m-d H:i:s'),
        'status'           => 'completed'
    ];

    $this->db->table('transactions')->insert($transaksi);
    $transaksi_id = $this->db->insertID();

    $membership_item = null;

    foreach ($data['cart'] as $item) {
        $detail = [
            'transaction_id' => $transaksi_id,
            'product_id'     => ($item['type'] === 'suplemen') ? $item['id'] : null,
            'package_id'     => ($item['type'] === 'membership') ? $item['id'] : null,
            'quantity'       => $item['qty'],
            'unit_price'     => $item['price'],
            'subtotal'       => $item['price'] * $item['qty']
        ];

        $this->db->table('transaction_details')->insert($detail);

        if ($item['type'] === 'membership') {
            $membership_item = $item;
        }
    }

// ==================== AKTIFKAN MEMBERSHIP ====================
if ($membership_item && $customerId) {

    // Ambil detail paket membership
    $package = $this->db->table('membership_packages')
                        ->where('id', $membership_item['id'])
                        ->get()->getRowArray();

    if ($package) {
        $duration_days = (int)($package['duration_days'] ?? 30);

        $start_date = date('Y-m-d');
        $end_date   = date('Y-m-d', strtotime("+$duration_days days"));

        // Simpan ke tabel member_subscriptions
        $subscription = [
            'member_id'      => $customerId,
            'package_id'     => $package['id'],
            'transaction_id' => $transaksi_id,
            'start_date'     => $start_date,
            'end_date'       => $end_date,
            'status'         => 'active',
            'created_at'     => date('Y-m-d H:i:s')
        ];

        $this->db->table('member_subscriptions')->insert($subscription);

        // Update expiry_date & status di tabel members
        $this->db->table('members')
                 ->where('id', $customerId)
                 ->update([
                     'expiry_date' => $end_date,
                     'is_active'   => 1,
                     'updated_at'  => date('Y-m-d H:i:s')
                 ]);

        // Optional: Log untuk debugging
        log_message('info', "Membership diaktifkan untuk member ID {$customerId} sampai {$end_date}");
    }
}

return $this->response->setJSON([
    'status'         => 'success',
    'invoice_number' => $invoice_number
]);
}
   // ===================== EDIT MEMBER =====================
public function memberEdit($id)
{
    $member = $this->db->table('members')
                       ->where('id', $id)
                       ->get()->getRowArray();

    if (!$member) {
        return redirect()->to('/kasir/member')->with('error', 'Member tidak ditemukan');
    }

    $data = [
        'title'  => 'Edit Member',
        'member' => $member
    ];

    return view('kasir/Member/edit', $data);
}

// ===================== UPDATE MEMBER =====================
public function memberUpdate($id)
{
    $data = [
        'nama'       => trim($this->request->getPost('nama')),
        'phone'      => trim($this->request->getPost('phone')),
        'email'      => trim($this->request->getPost('email') ?? ''),
        'gender'     => $this->request->getPost('gender'),
        'is_active'  => (int)$this->request->getPost('is_active'),   // 1 = Aktif, 0 = Tidak Aktif
        'updated_at' => date('Y-m-d H:i:s')
    ];

    $this->db->table('members')
             ->where('id', $id)
             ->update($data);

    return redirect()->to('/kasir/member')
                     ->with('success', '✅ Member berhasil diupdate!');
}

// ===================== DELETE MEMBER =====================
public function memberDelete($id)
{
    $this->db->table('members')->where('id', $id)->delete();

    return redirect()->to('/kasir/member')
                     ->with('success', '✅ Member berhasil dihapus!');
}
}