<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Supplier;
use App\Models\Obat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\PenjualanDetail;
use App\Models\PembelianDetail;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin
        User::create([
            'name' => 'Admin Apotek',
            'email' => 'admin@apotek.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Seed Apoteker
        User::create([
            'name' => 'Apoteker Sehat',
            'email' => 'apoteker@apotek.com',
            'password' => Hash::make('password123'),
            'role' => 'apoteker',
        ]);

        // 3. Seed Pelanggan User & Profile
        $pelangganUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        Pelanggan::create([
            'KdPelanggan' => 'PEL-0001',
            'NmPelanggan' => 'Budi Santoso',
            'Alamat' => 'Jl. Merdeka No. 10',
            'Kota' => 'Bandung',
            'Telpon' => '0812345678',
            'user_id' => $pelangganUser->id,
        ]);

        // 4. Seed Suppliers
        $sup1 = Supplier::create([
            'KdSuplier' => 'SPL-001',
            'NmSupler' => 'PT. Kimia Farma',
            'Alamat' => 'Jl. Kiara Condong No. 12',
            'Kota' => 'Bandung',
            'Telpon' => '022-720123',
        ]);

        $sup2 = Supplier::create([
            'KdSuplier' => 'SPL-002',
            'NmSupler' => 'PT. Kalbe Farma',
            'Alamat' => 'Jl. Jenderal Sudirman No. 45',
            'Kota' => 'Jakarta',
            'Telpon' => '021-456789',
        ]);

        // 5. Seed Drugs
        Obat::create([
            'KdObat' => 'OBT-001',
            'NmObat' => 'Paracetamol 500mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 5000,
            'HargaJual' => 7500,
            'Stok' => 100,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        Obat::create([
            'KdObat' => 'OBT-002',
            'NmObat' => 'Amoxicillin 500mg',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 10000,
            'HargaJual' => 15000,
            'Stok' => 50,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-10-15',
        ]);

        Obat::create([
            'KdObat' => 'OBT-003',
            'NmObat' => 'OBH Tropica',
            'Jenis' => 'Sirup',
            'Satuan' => 'Botol',
            'HargaBeli' => 15000,
            'HargaJual' => 22000,
            'Stok' => 30,
            'KdSuplier' => $sup1->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-08-01',
        ]);

        // Expired Drug
        Obat::create([
            'KdObat' => 'OBT-004',
            'NmObat' => 'Antasida Doen',
            'Jenis' => 'Tablet',
            'Satuan' => 'Strip',
            'HargaBeli' => 2000,
            'HargaJual' => 3500,
            'Stok' => 10,
            'KdSuplier' => $sup2->KdSuplier,
            'status' => 'aktif',
            'tanggal_kadaluarsa' => '2026-05-01', // Expired compared to June 22, 2026
        ]);
    }
}
