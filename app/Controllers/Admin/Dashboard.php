<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // ===================== DASHBOARD UTAMA =====================
    public function index()
    {
        $data = [
            'title'              => 'Dashboard Admin',
            'totalMember'        => $this->db->table('members')->countAll(),
            'totalKasir'         => $this->db->table('users')->where('role', 'kasir')->countAll(),
            'totalProduk'        => $this->db->table('products')->where('is_active', 1)->countAll(),
            'totalOmzetHariIni'  => $this->db->table('transactions')
                                ->select('COALESCE(SUM(total), 0) as omzet')
                                ->where('DATE(transaction_date)', date('Y-m-d'))
                                ->get()->getRow('omzet')
        ];

        return view('admin/dashboard', $data);
    }
    

    // ===================== DATA MEMBER =====================
public function memberList()
{
    $db = $this->db;

    $data = [
        'title'   => 'Member',

        // Total semua member
        'totalMembers' => $db->table('members')->countAll(),

        // Member Aktif → Berdasarkan expiry_date yang masih berlaku
        'activeMembers' => $db->table('members')
                            ->where('expiry_date IS NOT NULL')
                            ->where('expiry_date >=', date('Y-m-d'))
                            ->countAllResults(),

        // Member Baru (bulan ini)
        'newMembers' => $db->table('members')
                        ->where('MONTH(join_date)', date('m'))
                        ->where('YEAR(join_date)', date('Y'))
                        ->countAllResults(),

        // Akan Berakhir dalam 30 hari ke depan
        'expiringSoon' => $db->table('members')
                          ->where('expiry_date IS NOT NULL')
                          ->where('expiry_date >=', date('Y-m-d'))
                          ->where('expiry_date <=', date('Y-m-d', strtotime('+30 days')))
                          ->countAllResults(),

        // Data untuk tabel
        'members' => $db->table('members')
                    ->select('id, member_code, nama, phone, email, join_date, expiry_date, is_active')
                    ->orderBy('join_date', 'DESC')
                    ->get()->getResultArray()
    ];

    return view('admin/members/index', $data);
}

    public function memberNew()
    {
        return view('admin/members/new');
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

    return redirect()->to('/admin/members')
                     ->with('success', '✅ Member berhasil ditambahkan!');
}
public function memberEdit($id)
{
    $member = $this->db->table('members')
                       ->where('id', $id)
                       ->get()->getRowArray();

    if (!$member) {
        return redirect()->to('/admin/members')->with('error', 'Member tidak ditemukan');
    }

    $data = [
        'title'  => 'Edit Member',
        'member' => $member
    ];

    return view('admin/members/edit', $data);
}
// ===================== UPDATE MEMBER =====================
public function memberUpdate($id)
{
    $data = [
        'nama'        => trim($this->request->getPost('nama')),
        'phone'       => trim($this->request->getPost('phone')),
        'email'       => trim($this->request->getPost('email') ?? ''),
        'gender'      => $this->request->getPost('gender'),
        'is_active'   => (int)$this->request->getPost('is_active'),   // ← Ini yang penting
        'updated_at'  => date('Y-m-d H:i:s')
    ];

    $updated = $this->db->table('members')
                        ->where('id', $id)
                        ->update($data);

    if ($updated) {
        return redirect()->to('/admin/members')
                         ->with('success', '✅ Member berhasil diupdate!');
    } else {
        return redirect()->back()
                         ->with('error', 'Gagal mengupdate data member.');
    }
}
// ===================== HAPUS MEMBER =====================
public function memberDelete($id)
{
    $this->db->table('members')->where('id', $id)->delete();

    return redirect()->to('/admin/members')
                     ->with('success', '✅ Member berhasil dihapus!');
}

 // ===================== SUPLEMEN =====================
public function suplemenList()
{
    $data = [
        'title'      => 'Products',
        'suplemen'   => $this->db->table('products')
                        ->orderBy('created_at', 'DESC')
                        ->get()->getResultArray(),

        'totalProducts' => $this->db->table('products')->countAll(),
        'totalStock'    => $this->db->table('products')->selectSum('stock')->get()->getRow('stock') ?? 0,
        'lowStock'      => $this->db->table('products')
                           ->where('stock <=', 20)
                           ->where('is_active', 1)
                           ->countAll(),
        'totalRevenue'  => 0
    ];

    return view('admin/suplemen/index', $data);
}

    public function suplemenNew()
    {
        $data = ['title' => 'Tambah Suplemen Baru'];
        return view('admin/suplemen/new', $data);
    }

    public function suplemenCreate()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama'   => 'required|min_length[3]',
            'harga'  => 'required|numeric|greater_than[0]',
            'stok'   => 'required|integer|greater_than_equal_to[0]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'product_name' => trim($this->request->getPost('nama')),
            'price'        => $this->request->getPost('harga'),
            'category'     => trim($this->request->getPost('kategori')),
            'stock'        => $this->request->getPost('stok'),
            'is_active'    => 1,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s')
        ];

        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            $foto->move('uploads/suplemen/', $newName);
            $data['photo'] = $newName;
        }

        $this->db->table('products')->insert($data);

        return redirect()->to('/admin/suplemen')
                         ->with('success', '✅ Suplemen berhasil ditambahkan!');
    }
        // ===================== EDIT SUPLEMEN =====================
    public function suplemenEdit($id = null)
{
    if ($id === null) {
        return redirect()->to('/admin/suplemen')->with('error', 'ID tidak valid');
    }

    $product = $this->db->table('products')
                        ->where('id', $id)
                        ->get()->getRowArray();

    if (!$product) {
        return redirect()->to('/admin/suplemen')->with('error', 'Produk tidak ditemukan!');
    }

    $data = [
        'title'   => 'Edit Product',
        'product' => $product
    ];

    return view('admin/suplemen/edit', $data);
}
    // ===================== UPDATE SUPLEMEN =====================
    public function suplemenUpdate($id)
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama'  => 'required|min_length[3]',
            'harga' => 'required|numeric|greater_than[0]',
            'stok'  => 'required|integer|greater_than_equal_to[0]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'product_name' => trim($this->request->getPost('nama')),
            'price'        => $this->request->getPost('harga'),
            'category'     => trim($this->request->getPost('kategori') ?? ''),
            'stock'        => $this->request->getPost('stok'),
            'updated_at'   => date('Y-m-d H:i:s')
        ];

        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            $foto->move('uploads/suplemen/', $newName);
            $data['photo'] = $newName;
        }

        $this->db->table('products')->where('id', $id)->update($data);

        return redirect()->to('/admin/suplemen')
                         ->with('success', '✅ Suplemen berhasil diupdate!');
    }

    // ===================== HAPUS SUPLEMEN =====================
    public function suplemenDelete($id)
    {
        // Hapus foto lama
        $product = $this->db->table('products')->select('photo')->where('id', $id)->get()->getRow();
        if ($product && $product->photo) {
            $filepath = FCPATH . 'uploads/suplemen/' . $product->photo;
            if (file_exists($filepath)) unlink($filepath);
        }

        $this->db->table('products')->where('id', $id)->delete();

        return redirect()->to('/admin/suplemen')
                         ->with('success', '✅ Suplemen berhasil dihapus!');
    }

    // ===================== PAKET MEMBERSHIP =====================
    
public function packageList()
{
    $db = $this->db;

    $data = [
        'title'          => 'Membership',

        // Total semua paket (termasuk yang tidak aktif)
        'totalPackages'  => $db->table('membership_packages')->countAll(),

        // Paket yang aktif saja
        'activePackages' => $db->table('membership_packages')
                            ->where('is_active', 1)
                            ->countAllResults(),

        // Total Pendapatan dari paket (opsional)
        'totalRevenue'   => $db->table('transaction_details')
                            ->join('membership_packages', 'membership_packages.id = transaction_details.package_id')
                            ->select('COALESCE(SUM(transaction_details.subtotal), 0) as revenue')
                            ->get()->getRow('revenue'),

        // Paket yang akan kedaluwarsa (contoh 30 hari ke depan)
        'expiringSoon'   => $db->table('member_subscriptions')
                            ->where('status', 'active')
                            ->where('end_date >=', date('Y-m-d'))
                            ->where('end_date <=', date('Y-m-d', strtotime('+30 days')))
                            ->countAllResults(),

        // Data untuk tabel
        'packages'       => $db->table('membership_packages')
                            ->orderBy('created_at', 'DESC')
                            ->get()->getResultArray()
    ];

    return view('admin/packages/index', $data);
}

    public function packageNew()
    {
        return view('admin/packages/new');
    }

public function packageCreate()
{
    $validation = \Config\Services::validation();
    $validation->setRules([
        'package_name' => 'required|min_length[3]',
        'category'     => 'required',
        'price'        => 'required|numeric|greater_than[0]',
        'duration'     => 'required|integer|greater_than[0]',
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    $category = trim($this->request->getPost('category'));
    $duration = (int)$this->request->getPost('duration');

    $data = [
        'package_name'    => trim($this->request->getPost('package_name')),
        'package_code'    => 'PKG-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6)),
        'category'        => $category,
        'price'           => $this->request->getPost('price'),
        'description'     => $this->request->getPost('description'),
        'is_active'       => $this->request->getPost('is_active') ?? 1,
        'created_at'      => date('Y-m-d H:i:s'),

        // default null
        'duration_days'   => null,
        'duration_months'=> null
    ];

    // ===================== LOGIKA DURASI =====================
    if ($category === 'Harian') {
        $data['duration_days'] = $duration;
    } 
    elseif ($category === 'Mingguan') {
        $data['duration_days'] = $duration * 7; // contoh: 9 minggu = 63 hari
    } 
    elseif ($category === 'Bulanan') {
        $data['duration_months'] = $duration;
    } 
    else { // Elite (optional)
        $data['duration_days'] = $duration;
    }

    // ===================== UPLOAD FOTO =====================
    $photo = $this->request->getFile('photo');
    if ($photo && $photo->isValid() && !$photo->hasMoved()) {
        $newName = $photo->getRandomName();
        $photo->move('uploads/packages/', $newName);
        $data['photo'] = $newName;
    }

    // ===================== INSERT =====================
    $this->db->table('membership_packages')->insert($data);

    return redirect()->to('/admin/packages')
                     ->with('success', '✅ Paket membership berhasil ditambahkan!');
}
public function packageUpdate($id)
{
    $category = $this->request->getPost('category');
    $duration = (int)$this->request->getPost('duration');

    $data = [
        'package_name'    => trim($this->request->getPost('package_name')),
        'category'        => $category,
        'price'           => $this->request->getPost('price'),
        'description'     => $this->request->getPost('description'),
        'is_active'       => $this->request->getPost('is_active') ?? 1,
        'updated_at'      => date('Y-m-d H:i:s'),

        // reset dulu
        'duration_days'   => null,
        'duration_months'=> null
    ];

    // 🔥 LOGIKA SAMA KAYAK CREATE
    if ($category === 'Harian') {
        $data['duration_days'] = $duration;
    } 
    elseif ($category === 'Mingguan') {
        $data['duration_days'] = $duration * 7;
    } 
    elseif ($category === 'Bulanan') {
        $data['duration_months'] = $duration;
    } 
    else { // Elite
        $data['duration_days'] = $duration;
    }

    // Upload Foto
    $photo = $this->request->getFile('photo');
    if ($photo && $photo->isValid() && !$photo->hasMoved()) {
        $newName = $photo->getRandomName();
        $photo->move('uploads/packages/', $newName);
        $data['photo'] = $newName;
    }

    $this->db->table('membership_packages')
             ->where('id', $id)
             ->update($data);

    return redirect()->to('/admin/packages')
                     ->with('success', '✅ Paket membership berhasil diupdate!');
}
    // ===================== KELOLA USER (BARU DITAMBAHKAN) =====================

public function userList()
{
    $db = $this->db;

    $data = [
        'title' => 'Kelola User',

        'users' => $db->table('users')
                    ->orderBy('created_at', 'DESC')
                    ->get()
                    ->getResultArray(),

        // ✅ FIX DI SINI
        'totalUsers' => $db->table('users')->countAll(),

        'totalAdmin' => $db->table('users')
                        ->where('role', 'admin')
                        ->countAllResults(),

        'totalKasir' => $db->table('users')
                        ->where('role', 'kasir')
                        ->countAllResults(),

        'totalOwner' => $db->table('users')
                        ->where('role', 'owner')
                        ->countAllResults(),
    ];

    return view('admin/users/index', $data);
}

    public function userNew()       // admin/users/new
    {
        $data = [
            'title' => 'Tambah User Baru'
        ];
        return view('admin/users/new', $data);
    }

    public function userCreate()    // admin/users/create
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,kasir,owner]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'username'   => trim($this->request->getPost('username')),
            'email'      => trim($this->request->getPost('email')),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => $this->request->getPost('role'),
            'active'     => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->table('users')->insert($data);

        return redirect()->to('/admin/users')
                         ->with('success', '✅ User berhasil ditambahkan!');
    }

    // Tambahan method Edit & Delete (bisa kamu kembangkan nanti)
    public function userEdit($id)
    {
        $data = [
            'title' => 'Edit User',
            'user'  => $this->db->table('users')->where('id', $id)->get()->getRowArray()
        ];

        if (empty($data['user'])) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan');
        }

        return view('admin/users/edit', $data);
    }

    public function userUpdate($id)
    {
        // Logika update bisa ditambahkan nanti
        return redirect()->to('/admin/users')->with('success', 'User berhasil diupdate');
    }

    public function userDelete($id)
    {
        $this->db->table('users')->where('id', $id)->delete();
        return redirect()->to('/admin/users')
                         ->with('success', 'User berhasil dihapus!');
    }
public function transactionList()
{
    // Query pakai SQL mentah (raw query)
    $sql = "
        SELECT 
            t.*,
            m.nama as member_name,
            u.username as cashier_name,
            COALESCE(p.product_name, mp.package_name) as item_name,
            CASE 
                WHEN td.package_id IS NOT NULL THEN 'Membership'
                WHEN td.product_id IS NOT NULL THEN 'Suplemen'
                ELSE 'Lainnya'
            END as jenis_transaksi
        FROM transactions t
        LEFT JOIN members m ON m.id = t.member_id
        LEFT JOIN users u ON u.id = t.cashier_id
        LEFT JOIN transaction_details td ON td.transaction_id = t.id
        LEFT JOIN products p ON p.id = td.product_id
        LEFT JOIN membership_packages mp ON mp.id = td.package_id
        ORDER BY t.transaction_date DESC
    ";

    $transactions = $this->db->query($sql)->getResultArray();

    // === HITUNG SUMMARY ===
    $totalTransactions = $this->db->table('transactions')->countAllResults();

    $totalRevenue = $this->db->table('transactions')
                        ->select('COALESCE(SUM(total), 0) as revenue')
                        ->get()->getRow('revenue');

    $transactionsToday = $this->db->table('transactions')
                        ->where('DATE(transaction_date)', date('Y-m-d'))
                        ->countAllResults();

    $data = [
        'title'               => 'Transactions',
        'transactions'        => $transactions,
        'totalTransactions'   => $totalTransactions,
        'totalRevenue'        => $totalRevenue ?? 0,
        'transactionsToday'   => $transactionsToday
    ];

    return view('admin/transactions/index', $data);
}
// ===================== EDIT PAKET =====================
public function packageEdit($id)
{
    $package = $this->db->table('membership_packages')
                        ->where('id', $id)
                        ->get()->getRowArray();

    if (!$package) {
        return redirect()->to('/admin/packages')->with('error', 'Paket tidak ditemukan');
    }

    $data = [
        'title'    => 'Edit Paket Membership',
        'package'  => $package
    ];

    return view('admin/packages/edit', $data);
}


// ===================== HAPUS PAKET =====================
public function packageDelete($id)
{
    $this->db->table('membership_packages')
             ->where('id', $id)
             ->delete();

    return redirect()->to('/admin/packages')
                     ->with('success', '✅ Paket membership berhasil dihapus!');
}
    // ===================== SETTINGS / PROFILE =====================
public function settings()
{
    $user = $this->db->table('users')
                     ->where('id', session()->get('user_id'))
                     ->get()->getRowArray();

    $data = [
        'title' => 'Pengaturan Akun',
        'user'  => $user
    ];

    return view('admin/settings/index', $data);
}
public function settingsUpdate()
{
    $id = session()->get('user_id');

    $data = [
        'email'      => trim($this->request->getPost('email')),
        'username'   => trim($this->request->getPost('nama_lengkap')),
        'updated_at' => date('Y-m-d H:i:s')
    ];

    // Update Password
    $newPassword = $this->request->getPost('password_baru');
    if (!empty($newPassword)) {
        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Password minimal 6 karakter');
        }
        $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
    }

    // Upload Foto Profil
    $foto = $this->request->getFile('foto');
    if ($foto && $foto->isValid() && !$foto->hasMoved()) {
        if (!is_dir('uploads/profile')) {
            mkdir('uploads/profile', 0777, true);
        }
        
        $newName = $foto->getRandomName();
        $foto->move('uploads/profile/', $newName);
        $data['photo'] = $newName;
    }

    $this->db->table('users')->where('id', $id)->update($data);

    // === UPDATE SESSION AGAR SIDEBAR LANGSUNG BERUBAH ===
    $updatedUser = $this->db->table('users')
                            ->select('username, photo, role')
                            ->where('id', $id)
                            ->get()->getRowArray();

    session()->set([
        'username' => $updatedUser['username'],
        'photo'    => $updatedUser['photo'],
        'role'     => $updatedUser['role']
    ]);

    return redirect()->to('/admin/settings')
                     ->with('success', '✅ Profil berhasil diperbarui!');
}
}