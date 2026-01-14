<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'image.png',
            'password' => Hash::make('password'),
        ]);

        Company::create([
            'name' => 'PT InvoiceKu Indonesia',
            'email' => 'info@invoiceku.id',
            'phone' => '021-12345678',
            'address' => 'Jl. Sudirman No. 123',
            'city' => 'Jakarta Pusat',
            'province' => 'DKI Jakarta',
            'postal_code' => '10220',
            'npwp' => '01.234.567.8-901.000',
            'website' => 'https://invoiceku.id',
            'bank_name' => 'Bank Central Asia (BCA)',
            'bank_account_name' => 'PT InvoiceKu Indonesia',
            'bank_account_number' => '1234567890',
            'invoice_notes' => 'Pembayaran dapat dilakukan melalui transfer bank ke rekening yang tertera.',
            'invoice_footer' => 'Terima kasih atas kepercayaan Anda menggunakan layanan kami.',
        ]);

        PaymentMethod::create([
            'name' => 'Transfer Bank BCA',
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Central Asia (BCA)',
            'account_name' => 'PT InvoiceKu Indonesia',
            'account_number' => '1234567890',
            'instructions' => "1. Transfer ke rekening BCA 1234567890\n2. Gunakan nomor invoice sebagai berita transfer\n3. Konfirmasi pembayaran via WhatsApp",
            'is_active' => true,
        ]);

        PaymentMethod::create([
            'name' => 'Transfer Bank Mandiri',
            'type' => 'bank_transfer',
            'bank_name' => 'Bank Mandiri',
            'account_name' => 'PT InvoiceKu Indonesia',
            'account_number' => '0987654321',
            'instructions' => "1. Transfer ke rekening Mandiri 0987654321\n2. Gunakan nomor invoice sebagai berita transfer\n3. Konfirmasi pembayaran via WhatsApp",
            'is_active' => true,
        ]);

        PaymentMethod::create([
            'name' => 'Tunai',
            'type' => 'cash',
            'instructions' => 'Pembayaran tunai dapat dilakukan di kantor kami.',
            'is_active' => true,
        ]);

        Customer::create([
            'name' => 'PT Maju Bersama',
            'email' => 'finance@majubersama.co.id',
            'phone' => '08123456789',
            'address' => 'Jl. Gatot Subroto No. 45',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'postal_code' => '12930',
            'npwp' => '02.345.678.9-012.000',
            'contact_person' => 'Budi Santoso',
        ]);

        Customer::create([
            'name' => 'CV Teknologi Nusantara',
            'email' => 'admin@teknologi-nusantara.com',
            'phone' => '08198765432',
            'address' => 'Jl. HR Rasuna Said Kav. 10',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'postal_code' => '12940',
            'contact_person' => 'Dewi Anggraini',
        ]);

        Customer::create([
            'name' => 'Toko Elektronik Jaya',
            'email' => 'order@elektronikjaya.id',
            'phone' => '08567891234',
            'address' => 'Jl. Mangga Dua Raya No. 88',
            'city' => 'Jakarta Utara',
            'province' => 'DKI Jakarta',
            'postal_code' => '14430',
            'contact_person' => 'Ahmad Fadillah',
        ]);

        Product::create([
            'name' => 'Jasa Konsultasi IT',
            'code' => 'SVC-001',
            'description' => 'Layanan konsultasi teknologi informasi',
            'price' => 5000000,
            'unit' => 'jam',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Maintenance Server',
            'code' => 'SVC-002',
            'description' => 'Layanan pemeliharaan server bulanan',
            'price' => 3000000,
            'unit' => 'bulan',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Website Development',
            'code' => 'SVC-003',
            'description' => 'Jasa pembuatan website company profile',
            'price' => 15000000,
            'unit' => 'project',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mobile App Development',
            'code' => 'SVC-004',
            'description' => 'Jasa pembuatan aplikasi mobile (Android & iOS)',
            'price' => 50000000,
            'unit' => 'project',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Domain .co.id',
            'code' => 'PRD-001',
            'description' => 'Registrasi domain .co.id per tahun',
            'price' => 350000,
            'unit' => 'tahun',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Hosting Premium',
            'code' => 'PRD-002',
            'description' => 'Web hosting SSD 10GB per tahun',
            'price' => 1200000,
            'unit' => 'tahun',
            'is_active' => true,
        ]);
    }
}
