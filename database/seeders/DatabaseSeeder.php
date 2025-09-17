<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori 
        \App\Models\Kategori::create(['nama_kategori' => 'Makanan']);
        \App\Models\Kategori::create(['nama_kategori' => 'Minuman']);
        \App\Models\Kategori::create(['nama_kategori' => 'Laptop']);
        \App\Models\Kategori::create(['nama_kategori' => 'Handphone']);
        \App\Models\Kategori::create(['nama_kategori' => 'Mainan']);
        \App\Models\Kategori::create(['nama_kategori' => 'Kecantikan']);
        \App\Models\Kategori::create(['nama_kategori' => 'Kesehatan']);
        \App\Models\Kategori::create(['nama_kategori' => 'Elektronik']);

        // Menambah data pelanggan agar sesuai dengan transaksi
        $pelanggan = [
            ['nama' => 'Dodo Sidodo', 'alamat' => 'Padaherang', 'nomor_tlp' => '082277728283'],
            ['nama' => 'Hanifah', 'alamat' => 'Kalipucang', 'nomor_tlp' => '082277728283'],
            ['nama' => 'Budi Santoso', 'alamat' => 'Cirebon', 'nomor_tlp' => '081234567890'],
            ['nama' => 'Siti Aminah', 'alamat' => 'Bandung', 'nomor_tlp' => '087654321098'],
            ['nama' => 'Ahmad Fauzi', 'alamat' => 'Jakarta', 'nomor_tlp' => '089876543210'],
            ['nama' => 'Dewi Lestari', 'alamat' => 'Surabaya', 'nomor_tlp' => '085432109876'],
            ['nama' => 'Rudi Hartono', 'alamat' => 'Yogyakarta', 'nomor_tlp' => '081098765432'],
            ['nama' => 'Maya Sari', 'alamat' => 'Medan', 'nomor_tlp' => '087123456789'],
            ['nama' => 'Eko Prasetyo', 'alamat' => 'Semarang', 'nomor_tlp' => '089012345678'],
            ['nama' => 'Rina Wati', 'alamat' => 'Malang', 'nomor_tlp' => '085678901234']
        ];

        foreach ($pelanggan as $p) {
            \App\Models\Pelanggan::create($p);
        }

        // Menambah data users agar sesuai dengan transaksi
        $users = [
            ['nama' => 'Administrator', 'username' => 'admin2', 'role' => 'admin', 'password' => bcrypt('password123')],
            ['nama' => 'Administrator', 'username' => 'admin', 'role' => 'admin', 'password' => bcrypt('password')],
            ['nama' => 'Petugas', 'username' => 'petugas', 'role' => 'petugas', 'password' => bcrypt('password')],
            ['nama' => 'Kasir', 'username' => 'kasir', 'role' => 'kasir', 'password' => bcrypt('password')],
            ['nama' => 'Super Admin', 'username' => 'superadmin', 'role' => 'admin', 'password' => bcrypt('admin123')],
            ['nama' => 'Kasir 2', 'username' => 'kasir2', 'role' => 'kasir', 'password' => bcrypt('kasir123')],
            ['nama' => 'Petugas 2', 'username' => 'petugas2', 'role' => 'petugas', 'password' => bcrypt('petugas123')],
            ['nama' => 'Manager', 'username' => 'manager', 'role' => 'admin', 'password' => bcrypt('manager123')],
            ['nama' => 'Staff Gudang', 'username' => 'gudang', 'role' => 'petugas', 'password' => bcrypt('gudang123')],
            ['nama' => 'Kasir 3', 'username' => 'kasir3', 'role' => 'kasir', 'password' => bcrypt('kasir321')]
        ];

        foreach ($users as $u) {
            \App\Models\User::create($u);
        }

        $produkMakanan = [
            ['kode_produk' => '1001', 'nama_produk' => 'Chiki Taro', 'harga' => 5000],
            ['kode_produk' => '1003', 'nama_produk' => 'Indomie Ayam Bawang', 'harga' => 3500],
            ['kode_produk' => '1004', 'nama_produk' => 'Chitato Rasa BBQ', 'harga' => 8000],
            ['kode_produk' => '1005', 'nama_produk' => 'Oreo Original', 'harga' => 12000],
            ['kode_produk' => '1006', 'nama_produk' => 'Pringles Original', 'harga' => 25000],
            ['kode_produk' => '1007', 'nama_produk' => 'Beng-Beng', 'harga' => 4000],
            ['kode_produk' => '1008', 'nama_produk' => 'Tango Wafer', 'harga' => 6000],
            ['kode_produk' => '1009', 'nama_produk' => 'Richeese Nabati', 'harga' => 7500],
            ['kode_produk' => '1010', 'nama_produk' => 'Supermi Ayam Bawang', 'harga' => 3000],
            ['kode_produk' => '1011', 'nama_produk' => 'Malkist Abon', 'harga' => 9000]
        ];

        foreach ($produkMakanan as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 1,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(100, 300)
            ]);
        }

        // Produk Minuman (10 produk)
        $produkMinuman = [
            ['kode_produk' => '2001', 'nama_produk' => 'Le Mineral', 'harga' => 3500],
            ['kode_produk' => '2002', 'nama_produk' => 'Aqua 600ml', 'harga' => 3000],
            ['kode_produk' => '2003', 'nama_produk' => 'Coca Cola 330ml', 'harga' => 6000],
            ['kode_produk' => '2004', 'nama_produk' => 'Sprite 330ml', 'harga' => 6000],
            ['kode_produk' => '2005', 'nama_produk' => 'Fanta Orange 330ml', 'harga' => 6000],
            ['kode_produk' => '2006', 'nama_produk' => 'Teh Botol Sosro', 'harga' => 4500],
            ['kode_produk' => '2007', 'nama_produk' => 'Pocari Sweat', 'harga' => 7000],
            ['kode_produk' => '2008', 'nama_produk' => 'Mizone Apple Guava', 'harga' => 6500],
            ['kode_produk' => '2009', 'nama_produk' => 'Nutrisari Jeruk', 'harga' => 5000],
            ['kode_produk' => '2010', 'nama_produk' => 'Ultra Milk Coklat', 'harga' => 8000]
        ];

        foreach ($produkMinuman as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 2,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(100, 250)
            ]);
        }

        $produkLaptop = [
            ['kode_produk' => '3001', 'nama_produk' => 'ASUS VivoBook A416', 'harga' => 6500000],
            ['kode_produk' => '3002', 'nama_produk' => 'Lenovo IdeaPad 3', 'harga' => 7200000],
            ['kode_produk' => '3003', 'nama_produk' => 'HP Pavilion 14', 'harga' => 8500000],
            ['kode_produk' => '3004', 'nama_produk' => 'Acer Aspire 5', 'harga' => 7800000],
            ['kode_produk' => '3005', 'nama_produk' => 'Dell Inspiron 3515', 'harga' => 9200000],
            ['kode_produk' => '3006', 'nama_produk' => 'ASUS ROG Strix G15', 'harga' => 15000000],
            ['kode_produk' => '3007', 'nama_produk' => 'MacBook Air M1', 'harga' => 18000000],
            ['kode_produk' => '3008', 'nama_produk' => 'MSI Modern 14', 'harga' => 8800000],
            ['kode_produk' => '3009', 'nama_produk' => 'Thinkpad E14', 'harga' => 12000000],
            ['kode_produk' => '3010', 'nama_produk' => 'Surface Laptop 4', 'harga' => 16500000]
        ];

        foreach ($produkLaptop as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 3,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(100, 150)
            ]);
        }

        $produkHandphone = [
            ['kode_produk' => '4001', 'nama_produk' => 'Samsung Galaxy A54', 'harga' => 5500000],
            ['kode_produk' => '4002', 'nama_produk' => 'iPhone 14', 'harga' => 15000000],
            ['kode_produk' => '4003', 'nama_produk' => 'Xiaomi Redmi Note 12', 'harga' => 3200000],
            ['kode_produk' => '4004', 'nama_produk' => 'OPPO A78', 'harga' => 4200000],
            ['kode_produk' => '4005', 'nama_produk' => 'Vivo Y35', 'harga' => 3800000],
            ['kode_produk' => '4006', 'nama_produk' => 'Realme GT Neo 3', 'harga' => 6500000],
            ['kode_produk' => '4007', 'nama_produk' => 'Google Pixel 7', 'harga' => 8500000],
            ['kode_produk' => '4008', 'nama_produk' => 'Huawei Nova 10', 'harga' => 7200000],
            ['kode_produk' => '4009', 'nama_produk' => 'OnePlus Nord CE 3', 'harga' => 5800000],
            ['kode_produk' => '4010', 'nama_produk' => 'Nothing Phone 2', 'harga' => 9200000]
        ];

        foreach ($produkHandphone as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 4,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(100, 200)
            ]);
        }

        
        $produkMainan = [
            ['kode_produk' => '5001', 'nama_produk' => 'Hot Wheels Basic Car', 'harga' => 25000],
            ['kode_produk' => '5002', 'nama_produk' => 'Barbie Doll Classic', 'harga' => 180000],
            ['kode_produk' => '5003', 'nama_produk' => 'LEGO City Police', 'harga' => 450000],
            ['kode_produk' => '5004', 'nama_produk' => 'Puzzle 1000 pcs', 'harga' => 85000],
            ['kode_produk' => '5005', 'nama_produk' => 'Remote Control Car', 'harga' => 320000],
            ['kode_produk' => '5006', 'nama_produk' => 'Monopoly Indonesia', 'harga' => 250000],
            ['kode_produk' => '5007', 'nama_produk' => 'Rubik Cube 3x3', 'harga' => 45000],
            ['kode_produk' => '5008', 'nama_produk' => 'Play-Doh Set', 'harga' => 120000],
            ['kode_produk' => '5009', 'nama_produk' => 'Transformers Action Figure', 'harga' => 350000],
            ['kode_produk' => '5010', 'nama_produk' => 'Uno Card Game', 'harga' => 35000]
        ];

        foreach ($produkMainan as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 5,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(100, 300)
            ]);
        }

        // PRODUK BARU - Kategori Kecantikan (5 produk)
        $produkKecantikan = [
            ['kode_produk' => '6001', 'nama_produk' => 'Wardah Lightening Face Wash', 'harga' => 45000],
            ['kode_produk' => '6002', 'nama_produk' => 'Emina Bright Stuff Moisturizer', 'harga' => 35000],
            ['kode_produk' => '6003', 'nama_produk' => 'Pixy UV Whitening Cream', 'harga' => 55000],
            ['kode_produk' => '6004', 'nama_produk' => 'Make Over Lip Cream Matte', 'harga' => 85000],
            ['kode_produk' => '6005', 'nama_produk' => 'Sariayu Martha Tilaar Foundation', 'harga' => 120000]
        ];

        foreach ($produkKecantikan as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 6,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(50, 150)
            ]);
        }

        // PRODUK BARU - Kategori Kesehatan (5 produk)
        $produkKesehatan = [
            ['kode_produk' => '7001', 'nama_produk' => 'Vitamin C 1000mg Blackmores', 'harga' => 185000],
            ['kode_produk' => '7002', 'nama_produk' => 'Paracetamol 500mg Sanmol', 'harga' => 25000],
            ['kode_produk' => '7003', 'nama_produk' => 'Antangin JRG Sachet', 'harga' => 15000],
            ['kode_produk' => '7004', 'nama_produk' => 'Minyak Kayu Putih Cap Lang', 'harga' => 35000],
            ['kode_produk' => '7005', 'nama_produk' => 'Betadine Antiseptic Solution', 'harga' => 45000]
        ];

        foreach ($produkKesehatan as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 7,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(50, 200)
            ]);
        }

        // PRODUK BARU - Kategori Elektronik (5 produk)
        $produkElektronik = [
            ['kode_produk' => '8001', 'nama_produk' => 'Samsung Smart TV 43 inch', 'harga' => 4500000],
            ['kode_produk' => '8002', 'nama_produk' => 'Rice Cooker Miyako MCM-508', 'harga' => 350000],
            ['kode_produk' => '8003', 'nama_produk' => 'Blender Philips HR2115', 'harga' => 450000],
            ['kode_produk' => '8004', 'nama_produk' => 'Iron Philips HD1173', 'harga' => 275000],
            ['kode_produk' => '8005', 'nama_produk' => 'Speaker JBL Go 3 Portable', 'harga' => 650000]
        ];

        foreach ($produkElektronik as $p) {
            \App\Models\Produk::create([
                'kategori_id' => 8,
                'kode_produk' => $p['kode_produk'],
                'nama_produk' => $p['nama_produk'],
                'harga' => $p['harga'],
                'harga_produk' => $p['harga'],
                'stok' => rand(50, 100)
            ]);
        }

        // Suppliers termasuk untuk kategori baru
        $suppliers = [
            'Toko Haji Faqih', 'Agen Le Mineral', 'Distributor Elektronik Jakarta',
            'PT Mitra Teknologi', 'CV Berkah Jaya', 'Supplier Mainan Bandung',
            'Toko Komputer Cipta', 'Distributor HP Center', 'Gudang Mainan Anak',
            'Electronic Store', 'Apotek Sehat', 'Beauty Store Central', 'Distributor Kesehatan Prima',
            'CV Elektronik Mandiri', 'Toko Kecantikan Indah'
        ];

        // Stok untuk SEMUA produk (47 total) - TERMASUK PRODUK BARU
        for ($i = 1; $i <= 47; $i++) {
            $jumlahStok = ($i > 32) ? rand(50, 200) : rand(100, 300); // Minimal 50 untuk produk baru
            
            \App\Models\Stok::create([
                'produk_id' => $i,
                'nama_suplier' => $suppliers[array_rand($suppliers)],
                'jumlah' => $jumlahStok,
                'tanggal' => date('Y-m-d', strtotime('-' . rand(1, 30) . ' days'))
            ]);
        }

        $transaksi = [
            ['user_id' => 1, 'pelanggan_id' => 1, 'subtotal' => 8500, 'pajak' => 850, 'total' => 9350, 'tunai' => 10000, 'kembalian' => 650],
            ['user_id' => 2, 'pelanggan_id' => 2, 'subtotal' => 13500, 'pajak' => 1350, 'total' => 14850, 'tunai' => 20000, 'kembalian' => 5150],
            ['user_id' => 3, 'pelanggan_id' => 3, 'subtotal' => 6500000, 'pajak' => 650000, 'total' => 7150000, 'tunai' => 7200000, 'kembalian' => 50000],
            ['user_id' => 4, 'pelanggan_id' => 4, 'subtotal' => 5500000, 'pajak' => 550000, 'total' => 6050000, 'tunai' => 6100000, 'kembalian' => 50000],
            ['user_id' => 5, 'pelanggan_id' => 5, 'subtotal' => 180000, 'pajak' => 18000, 'total' => 198000, 'tunai' => 200000, 'kembalian' => 2000],
            ['user_id' => 6, 'pelanggan_id' => 6, 'subtotal' => 450000, 'pajak' => 45000, 'total' => 495000, 'tunai' => 500000, 'kembalian' => 5000],
            ['user_id' => 7, 'pelanggan_id' => 7, 'subtotal' => 25000, 'pajak' => 2500, 'total' => 27500, 'tunai' => 30000, 'kembalian' => 2500],
            ['user_id' => 8, 'pelanggan_id' => 8, 'subtotal' => 320000, 'pajak' => 32000, 'total' => 352000, 'tunai' => 400000, 'kembalian' => 48000],
            ['user_id' => 9, 'pelanggan_id' => 9, 'subtotal' => 85000, 'pajak' => 8500, 'total' => 93500, 'tunai' => 100000, 'kembalian' => 6500],
            ['user_id' => 10, 'pelanggan_id' => 10, 'subtotal' => 120000, 'pajak' => 12000, 'total' => 132000, 'tunai' => 150000, 'kembalian' => 18000]
        ];

        foreach ($transaksi as $index => $t) {
            \App\Models\Penjualan::create([
                'user_id' => $t['user_id'],
                'pelanggan_id' => $t['pelanggan_id'],
                'nomor_transaksi' => date('Ymd') . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'tanggal' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days')),
                'subtotal' => $t['subtotal'],
                'pajak' => $t['pajak'],
                'total' => $t['total'],
                'tunai' => $t['tunai'],
                'kembalian' => $t['kembalian']
            ]);
        }

        $detailPenjualan = [
            ['penjualan_id' => 1, 'produk_id' => 1, 'jumlah' => 1, 'harga_produk' => 5000, 'subtotal' => 5000],
            ['penjualan_id' => 1, 'produk_id' => 12, 'jumlah' => 1, 'harga_produk' => 3500, 'subtotal' => 3500],
            ['penjualan_id' => 2, 'produk_id' => 2, 'jumlah' => 1, 'harga_produk' => 3500, 'subtotal' => 3500],
            ['penjualan_id' => 2, 'produk_id' => 13, 'jumlah' => 1, 'harga_produk' => 3000, 'subtotal' => 3000],
            ['penjualan_id' => 2, 'produk_id' => 17, 'jumlah' => 1, 'harga_produk' => 7000, 'subtotal' => 7000],
            ['penjualan_id' => 3, 'produk_id' => 23, 'jumlah' => 1, 'harga_produk' => 6500000, 'subtotal' => 6500000],
            ['penjualan_id' => 4, 'produk_id' => 24, 'jumlah' => 1, 'harga_produk' => 5500000, 'subtotal' => 5500000],
            ['penjualan_id' => 5, 'produk_id' => 26, 'jumlah' => 1, 'harga_produk' => 180000, 'subtotal' => 180000],
            ['penjualan_id' => 6, 'produk_id' => 27, 'jumlah' => 1, 'harga_produk' => 450000, 'subtotal' => 450000],
            ['penjualan_id' => 7, 'produk_id' => 25, 'jumlah' => 1, 'harga_produk' => 25000, 'subtotal' => 25000],
            ['penjualan_id' => 8, 'produk_id' => 29, 'jumlah' => 1, 'harga_produk' => 320000, 'subtotal' => 320000],
            ['penjualan_id' => 9, 'produk_id' => 28, 'jumlah' => 1, 'harga_produk' => 85000, 'subtotal' => 85000],
            ['penjualan_id' => 10, 'produk_id' => 30, 'jumlah' => 1, 'harga_produk' => 120000, 'subtotal' => 120000],
        ];

        foreach ($detailPenjualan as $d) {
            \App\Models\DetilPenjualan::create($d);
        }
    }
}