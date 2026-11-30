<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();
        $branches = Branch::all();
        $employees = Employee::where('is_active', true)->orderBy('id')->get();

        $categoriesData = [
            [
                'name' => 'Laptop & Komputer Portabel',
                'code' => 'LAPTOP',
                'description' => 'Unit laptop kerja untuk mobilitas pegawai staf, lead, dan manajer.',
            ],
            [
                'name' => 'PC Desktop & Workstation',
                'code' => 'PC-DESK',
                'description' => 'Perangkat komputer meja untuk tim operasional dan back-office cabang.',
            ],
            [
                'name' => 'Monitor & Display',
                'code' => 'MONITOR',
                'description' => 'Layar monitor eksternal 24-27 inci penunjang produktivitas kerja.',
            ],
            [
                'name' => 'Smartphone & Tablet Operasional',
                'code' => 'MOBILE',
                'description' => 'Gawai komunikasi dan inspeksi lapangan untuk petugas servis.',
            ],
            [
                'name' => 'Kendaraan Operasional',
                'code' => 'VEHICLE',
                'description' => 'Mobil atau motor dinas inventaris operasional antar kantor cabang.',
            ],
            [
                'name' => 'Perangkat Jaringan & Komunikasi',
                'code' => 'NETWORK',
                'description' => 'Router, switch, access point, dan perangkat infrastruktur IT.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['code']] = AssetCategory::firstOrCreate(
                ['code' => $cat['code']],
                ['name' => $cat['name'], 'description' => $cat['description'], 'is_active' => true]
            );
        }

        $sampleAssets = [
            // Laptop assigned to employees
            [
                'asset_code' => 'AST-LPT-2026-001',
                'name' => 'Lenovo ThinkPad T14 Gen 4',
                'category_code' => 'LAPTOP',
                'brand' => 'Lenovo',
                'model_type' => 'Core i7-1365U, 16GB RAM, 512GB SSD',
                'serial_number' => 'PF49B010',
                'purchase_date' => Carbon::now()->subMonths(8)->format('Y-m-d'),
                'purchase_cost' => 18500000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 0,
                'specifications' => 'Windows 11 Pro, Charger USB-C 65W, Tas Original',
                'notes' => 'Aset inventaris kerja standar engineer.',
            ],
            [
                'asset_code' => 'AST-LPT-2026-002',
                'name' => 'MacBook Pro 14 M3',
                'category_code' => 'LAPTOP',
                'brand' => 'Apple',
                'model_type' => 'Apple M3 Pro 18GB Unified, 512GB SSD',
                'serial_number' => 'C02G90XYZ1',
                'purchase_date' => Carbon::now()->subMonths(6)->format('Y-m-d'),
                'purchase_cost' => 31000000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 1,
                'specifications' => 'macOS Sonoma, Space Grey, MagSafe Charger 70W',
                'notes' => 'Perangkat utama software architecture & lead.',
            ],
            [
                'asset_code' => 'AST-LPT-2026-003',
                'name' => 'Dell Latitude 5440',
                'category_code' => 'LAPTOP',
                'brand' => 'Dell',
                'model_type' => 'Core i5-1345U, 16GB RAM, 256GB SSD',
                'serial_number' => '8F092312',
                'purchase_date' => Carbon::now()->subMonths(5)->format('Y-m-d'),
                'purchase_cost' => 14200000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 2,
                'specifications' => 'Windows 11 Pro, Charger Dell 65W Type-C',
                'notes' => 'Laptop operasional divisi HR & Finance.',
            ],
            [
                'asset_code' => 'AST-LPT-2026-004',
                'name' => 'Lenovo ThinkPad E14 Gen 5',
                'category_code' => 'LAPTOP',
                'brand' => 'Lenovo',
                'model_type' => 'Ryzen 7 7730U, 16GB RAM, 512GB SSD',
                'serial_number' => 'PF331890',
                'purchase_date' => Carbon::now()->subMonths(4)->format('Y-m-d'),
                'purchase_cost' => 12800000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 3,
                'specifications' => 'Windows 11 Pro, Sleeve Bag',
                'notes' => 'Laptop penugasan talent acquisition recruiter.',
            ],
            [
                'asset_code' => 'AST-LPT-2026-005',
                'name' => 'HP EliteBook 840 G10',
                'category_code' => 'LAPTOP',
                'brand' => 'HP',
                'model_type' => 'Core i7-1360P, 32GB RAM, 1TB SSD',
                'serial_number' => '5CG4019293',
                'purchase_date' => Carbon::now()->subMonths(7)->format('Y-m-d'),
                'purchase_cost' => 24000000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 4,
                'specifications' => 'Fingerprint sensor, Windows 11 Enterprise',
                'notes' => 'Laptop penugasan department manager IT.',
            ],

            // Monitor & Mobile assigned
            [
                'asset_code' => 'AST-MON-2026-001',
                'name' => 'Dell UltraSharp U2724D',
                'category_code' => 'MONITOR',
                'brand' => 'Dell',
                'model_type' => '27 inch QHD IPS Black 120Hz',
                'serial_number' => 'CN00192837',
                'purchase_date' => Carbon::now()->subMonths(6)->format('Y-m-d'),
                'purchase_cost' => 7500000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 1,
                'specifications' => 'Kabel DP, HDMI, Kabel Type-C 90W PD',
                'notes' => 'Monitor kerja workstation lead developer.',
            ],
            [
                'asset_code' => 'AST-MOB-2026-001',
                'name' => 'Samsung Galaxy A55 5G',
                'category_code' => 'MOBILE',
                'brand' => 'Samsung',
                'model_type' => '8GB/256GB Awesome Navy',
                'serial_number' => 'R5CX001928',
                'purchase_date' => Carbon::now()->subMonths(3)->format('Y-m-d'),
                'purchase_cost' => 5999000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 5,
                'specifications' => 'SIM Card pascabayar kantor, tempered glass terpasang',
                'notes' => 'Ponsel operasional customer support & field inspector.',
            ],

            // Available in warehouse / inventory
            [
                'asset_code' => 'AST-LPT-2026-006',
                'name' => 'Lenovo ThinkPad T14 Gen 4 (Cadangan)',
                'category_code' => 'LAPTOP',
                'brand' => 'Lenovo',
                'model_type' => 'Core i5-1345U, 16GB RAM, 512GB SSD',
                'serial_number' => 'PF49B999',
                'purchase_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
                'purchase_cost' => 16800000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_AVAILABLE,
                'employee_index' => null,
                'specifications' => 'Brand new in box, siap onboarding karyawan baru',
                'notes' => 'Stok gudang IT HQ.',
            ],
            [
                'asset_code' => 'AST-LPT-2026-007',
                'name' => 'Dell Latitude 5440 (Cadangan)',
                'category_code' => 'LAPTOP',
                'brand' => 'Dell',
                'model_type' => 'Core i5-1345U, 16GB RAM, 256GB SSD',
                'serial_number' => '8F099999',
                'purchase_date' => Carbon::now()->subMonths(1)->format('Y-m-d'),
                'purchase_cost' => 14200000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_AVAILABLE,
                'employee_index' => null,
                'specifications' => 'Unit baru segel',
                'notes' => 'Stok pengadaan kuartal berjalan.',
            ],
            [
                'asset_code' => 'AST-MON-2026-002',
                'name' => 'LG 24QP500-B 24 Inch QHD',
                'category_code' => 'MONITOR',
                'brand' => 'LG',
                'model_type' => '24 inch IPS 75Hz HDR10',
                'serial_number' => '401NDTE0192',
                'purchase_date' => Carbon::now()->subMonths(4)->format('Y-m-d'),
                'purchase_cost' => 2800000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_AVAILABLE,
                'employee_index' => null,
                'specifications' => 'Kabel HDMI, adaptor original',
                'notes' => 'Tersimpan di ruang logistik IT.',
            ],
            [
                'asset_code' => 'AST-DSK-2026-001',
                'name' => 'HP ProDesk 400 G9 Mini PC',
                'category_code' => 'PC-DESK',
                'brand' => 'HP',
                'model_type' => 'Core i5-12500T, 16GB, 512GB SSD',
                'serial_number' => '8CC2910023',
                'purchase_date' => Carbon::now()->subMonths(10)->format('Y-m-d'),
                'purchase_cost' => 11500000,
                'condition' => Asset::CONDITION_FAIR,
                'status' => Asset::STATUS_AVAILABLE,
                'employee_index' => null,
                'specifications' => 'Mini PC kompak, mouse dan keyboard HP kabel',
                'notes' => 'Cadangan front-desk teller/resepsionis.',
            ],

            // Maintenance / under repair
            [
                'asset_code' => 'AST-LPT-2026-008',
                'name' => 'MacBook Air M1 2020',
                'category_code' => 'LAPTOP',
                'brand' => 'Apple',
                'model_type' => 'M1 8GB, 256GB Space Grey',
                'serial_number' => 'C02DJ02194',
                'purchase_date' => Carbon::now()->subMonths(24)->format('Y-m-d'),
                'purchase_cost' => 15000000,
                'condition' => Asset::CONDITION_UNDER_REPAIR,
                'status' => Asset::STATUS_MAINTENANCE,
                'employee_index' => null,
                'specifications' => 'Unit eks pegawai resign, kendala baterai drop service recommended',
                'notes' => 'Sedang dalam klaim pergantian baterai di authorized service center.',
            ],
            [
                'asset_code' => 'AST-NET-2026-001',
                'name' => 'MikroTik Cloud Core Router CCR1009',
                'category_code' => 'NETWORK',
                'brand' => 'MikroTik',
                'model_type' => 'CCR1009-7G-1C-1S+',
                'serial_number' => 'B492019A821',
                'purchase_date' => Carbon::now()->subMonths(18)->format('Y-m-d'),
                'purchase_cost' => 8900000,
                'condition' => Asset::CONDITION_DAMAGED,
                'status' => Asset::STATUS_MAINTENANCE,
                'employee_index' => null,
                'specifications' => 'Port SFP 10G mengalami fluktuasi sinyal optik',
                'notes' => 'Dalam evaluasi teknisi network data center.',
            ],

            // Vehicles
            [
                'asset_code' => 'AST-VEH-2026-001',
                'name' => 'Toyota Avanza 1.5 G CVT',
                'category_code' => 'VEHICLE',
                'brand' => 'Toyota',
                'model_type' => 'Mobil Dinas Operasional B 1849 IRN',
                'serial_number' => 'MHKM19280192',
                'purchase_date' => Carbon::now()->subMonths(14)->format('Y-m-d'),
                'purchase_cost' => 265000000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 6,
                'specifications' => 'STNK aktif, asuransi all risk aktif hingga Nov 2027',
                'notes' => 'Kendaraan operasional general affairs kantor pusat.',
            ],
            [
                'asset_code' => 'AST-VEH-2026-002',
                'name' => 'Honda Vario 160 CBS',
                'category_code' => 'VEHICLE',
                'brand' => 'Honda',
                'model_type' => 'Sepeda Motor Kurir B 3921 KMN',
                'serial_number' => 'MH1KF019281',
                'purchase_date' => Carbon::now()->subMonths(9)->format('Y-m-d'),
                'purchase_cost' => 27500000,
                'condition' => Asset::CONDITION_GOOD,
                'status' => Asset::STATUS_ASSIGNED,
                'employee_index' => 7,
                'specifications' => 'Termasuk helm dinas dan box surat motor',
                'notes' => 'Sepeda motor dinas operasional dokumen internal.',
            ],
        ];

        foreach ($sampleAssets as $idx => $assetData) {
            $cat = $categories[$assetData['category_code']] ?? $categories['LAPTOP'];
            $employeeId = null;
            if ($assetData['status'] === Asset::STATUS_ASSIGNED && $assetData['employee_index'] !== null && isset($employees[$assetData['employee_index']])) {
                $employeeId = $employees[$assetData['employee_index']]->id;
            }

            $branchId = $branches->isNotEmpty() ? $branches[$idx % $branches->count()]->id : null;

            Asset::firstOrCreate(
                ['asset_code' => $assetData['asset_code']],
                [
                    'name' => $assetData['name'],
                    'asset_category_id' => $cat->id,
                    'company_id' => $company?->id,
                    'branch_id' => $branchId,
                    'brand' => $assetData['brand'],
                    'model_type' => $assetData['model_type'],
                    'serial_number' => $assetData['serial_number'],
                    'purchase_date' => $assetData['purchase_date'],
                    'purchase_cost' => $assetData['purchase_cost'],
                    'condition' => $assetData['condition'],
                    'status' => $assetData['status'],
                    'current_employee_id' => $employeeId,
                    'specifications' => $assetData['specifications'],
                    'notes' => $assetData['notes'],
                ]
            );
        }
    }
}
