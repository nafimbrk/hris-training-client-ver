<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable observer during seeding to avoid user_id null error
        Karyawan::flushEventListeners();

        $karyawanData = [
            // Plant Manager
            [
                'nik' => '8804',
                'nama_karyawan' => 'Tohap Sirait',
                'department' => 'Plant manager',
                'seksi' => 'Plant',
                'jabatan' => 'Plant Manager',
                'lok' => 'PBM',
                'manager' => 'Paul Iman Parasi Pandjaitan',
            ],
            // Engineering Department
            [
                'nik' => '0603',
                'nama_karyawan' => 'Nofendra Kahar',
                'department' => 'Engineering',
                'seksi' => 'Engineering',
                'jabatan' => 'Manager',
                'lok' => 'PBM',
                'manager' => 'Paul Iman Parasi Pandjaitan',
            ],
          
            // FMD - Elektrik
            [
                'nik' => '5909',
                'nama_karyawan' => 'Giher Manurung',
                'department' => 'FMD',
                'seksi' => 'Elektrik',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Gindo Leonard Manahan Simanjuntak',
            ],
         
            // FMD - Facility
            [
                'nik' => '5980',
                'nama_karyawan' => 'Ilham Priono',
                'department' => 'FMD',
                'seksi' => 'Facility',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Gindo Leonard Manahan Simanjuntak',
            ],
            // FMD - Mekanik
            [
                'nik' => '9924',
                'nama_karyawan' => 'Hitler Pardamean Manurung',
                'department' => 'FMD',
                'seksi' => 'Mekanik',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Gindo Leonard Manahan Simanjuntak',
            ],

            // GA - Sekretariat
            [
                'nik' => '6077',
                'nama_karyawan' => 'Aldo Saputra',
                'department' => 'Sek',
                'seksi' => 'Sekretariat',
                'jabatan' => 'Driver',
                'lok' => 'PBM',
                'manager' => 'Listianingsih',
            ],

            // HSE
            [
                'nik' => '1561',
                'nama_karyawan' => 'Asdar',
                'department' => 'HSE',
                'seksi' => 'HSE',
                'jabatan' => 'Act HSE Spv',
                'lok' => 'PBM',
                'manager' => 'Christianto',
            ],
          
            // HRD
            [
                'nik' => '1422',
                'nama_karyawan' => 'Yessy Anggraini',
                'department' => 'HRD',
                'seksi' => 'HRD',
                'jabatan' => 'HRD Staff',
                'lok' => 'PBM',
                'manager' => 'Irawan Firdiyanto',
            ],
          
            // Finance
            [
                'nik' => '802',
                'nama_karyawan' => 'Sofie Tessa Tuwonaung',
                'department' => 'ACC',
                'seksi' => 'Finance',
                'jabatan' => 'Staff',
                'lok' => 'PBM',
                'manager' => 'Tohap Sirait',
            ],
           
            // Costing
            [
                'nik' => '1607',
                'nama_karyawan' => 'Yessika Afryana Sitindaon',
                'department' => 'ACC',
                'seksi' => 'Costing',
                'jabatan' => 'Staff',
                'lok' => 'PBM',
                'manager' => 'Tohap Sirait',
            ],
          
            // POD - Perforated Pipe
            [
                'nik' => '709',
                'nama_karyawan' => 'Saepudin Anwar',
                'department' => 'POD',
                'seksi' => 'Perforated Pipe',
                'jabatan' => 'Operator',
                'lok' => 'PBM',
                'manager' => 'Harjono Leonart Siahaan',
            ],
       
            // POD - Machining & Accessories
            [
                'nik' => '9708',
                'nama_karyawan' => 'Benget Sihombing',
                'department' => 'POD',
                'seksi' => 'Machining & Accessories',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Harjono Leonart Siahaan',
            ],
            
            // POD - Premium Screen
            [
                'nik' => '5963',
                'nama_karyawan' => 'Yusuf Rony Gultom',
                'department' => 'POD',
                'seksi' => 'Premium Screen',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Harjono Leonart Siahaan',
            ],
        
            // POD - Threading Process
            [
                'nik' => '9918',
                'nama_karyawan' => 'Wemangsyah Manurung',
                'department' => 'POD',
                'seksi' => 'Threading Process',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Harjono Leonart Siahaan',
            ],
         
            // POD - Welding
            [
                'nik' => '2104',
                'nama_karyawan' => 'Yono',
                'department' => 'POD',
                'seksi' => 'Welding',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Harjono Leonart Siahaan',
            ],
         
            // POD - Wire Wrap Screen
            [
                'nik' => '1413',
                'nama_karyawan' => 'Irvan Simanjuntak',
                'department' => 'POD',
                'seksi' => 'Wire Wrap Screen',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Harjono Leonart Siahaan',
            ],
         
            // PPIC
            [
                'nik' => '1518',
                'nama_karyawan' => 'Muh. Afandi',
                'department' => 'PPIC',
                'seksi' => 'PPC',
                'jabatan' => 'Manager',
                'lok' => 'PBM',
                'manager' => 'Paul Iman Parasi Pandajitan',
            ],
         
            // PSD
            [
                'nik' => '8901',
                'nama_karyawan' => 'Berton Siagian',
                'department' => 'PSD',
                'seksi' => 'Procurement',
                'jabatan' => 'Section Head',
                'lok' => 'PBM',
                'manager' => 'Tohap Sirait',
            ],
          
            // Shipping
            [
                'nik' => '6016',
                'nama_karyawan' => 'Jacgar Valentino Simamora',
                'department' => 'PSD',
                'seksi' => 'Shipping',
                'jabatan' => 'Staff',
                'lok' => 'PBM',
                'manager' => 'Tohap Sirait',
            ],
        
            // QA - QC
            [
                'nik' => '1303',
                'nama_karyawan' => 'Meinur Sitanggang',
                'department' => 'QA',
                'seksi' => 'QC',
                'jabatan' => 'Manager',
                'lok' => 'PBM',
                'manager' => 'Paul Iman Parasi Pandjaitan',
            ],
         
            // QMR
            [
                'nik' => '1424',
                'nama_karyawan' => 'Alvian Sumantri',
                'department' => 'QMR',
                'seksi' => 'QMR',
                'jabatan' => 'Manager',
                'lok' => 'PBM',
                'manager' => 'Paul Iman Parasi Pandjaitan',
            ],
          
        ];

        foreach ($karyawanData as $data) {
            Karyawan::updateOrCreate(
                ['nik' => $data['nik']],
                $data
            );
        }
    }
}
