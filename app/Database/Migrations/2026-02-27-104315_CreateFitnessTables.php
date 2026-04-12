<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFitnessTables extends Migration
{
    public function up()
    {
        // 1. members
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'telepon'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'alamat'      => ['type' => 'TEXT', 'null' => true],
            'email'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'default' => 'CURRENT_TIMESTAMP'],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true, 'on_update' => 'CURRENT_TIMESTAMP'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('members');

        // 2. paket_membership
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'nama_paket'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'durasi_hari' => ['type' => 'INT'],
            'harga'       => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'default' => 'CURRENT_TIMESTAMP'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('paket_membership');

        // 3. membership_aktif
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'member_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'paket_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'tgl_mulai'     => ['type' => 'DATE'],
            'tgl_berakhir'  => ['type' => 'DATE'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['aktif','expired','dibatalkan'], 'default' => 'aktif'],
            'created_by'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'default' => 'CURRENT_TIMESTAMP'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('member_id');
        $this->forge->addForeignKey('member_id', 'members', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('paket_id', 'paket_membership', 'id', '', 'CASCADE');
        $this->forge->createTable('membership_aktif');

        // 4. produk
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'harga_jual' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'stok'       => ['type' => 'INT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'default' => 'CURRENT_TIMESTAMP'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('produk');

        // 5. transaksi
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'no_invoice'    => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'tipe'          => ['type' => 'ENUM', 'constraint' => ['membership','gym_masuk','penjualan','lainnya']],
            'member_id'     => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'user_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'total'         => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'bayar'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'kembalian'     => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'catatan'       => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'default' => 'CURRENT_TIMESTAMP'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('transaksi');

        // 6. transaksi_detail
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'transaksi_id'  => ['type' => 'BIGINT', 'unsigned' => true],
            'jenis_item'    => ['type' => 'ENUM', 'constraint' => ['paket','produk','gym_masuk']],
            'ref_id'        => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'qty'           => ['type' => 'INT', 'default' => 1],
            'harga_satuan'  => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'      => ['type' => 'DECIMAL', 'constraint' => '14,2'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('transaksi_id', 'transaksi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('transaksi_detail');

        // 7. setting
        $this->forge->addField([
            'id'                  => ['type' => 'TINYINT', 'unsigned' => true, 'constraint' => 1],
            'harga_gym_nonmember' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 25000.00],
            'jam_buka'            => ['type' => 'TIME', 'default' => '06:00:00'],
            'jam_tutup'           => ['type' => 'TIME', 'default' => '22:00:00'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('setting');

        // Insert default setting
        $this->db->table('setting')->insert(['id' => 1]);
    }

    public function down()
    {
        $this->forge->dropTable('transaksi_detail', true);
        $this->forge->dropTable('transaksi', true);
        $this->forge->dropTable('produk', true);
        $this->forge->dropTable('membership_aktif', true);
        $this->forge->dropTable('paket_membership', true);
        $this->forge->dropTable('members', true);
        $this->forge->dropTable('setting', true);
    }
}