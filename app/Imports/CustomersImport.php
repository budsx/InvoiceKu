<?php

namespace App\Imports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CustomersImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Customer([
            'name' => $row['nama'],
            'email' => $row['email'] ?? null,
            'phone' => $row['telepon'] ?? null,
            'address' => $row['alamat'] ?? null,
            'city' => $row['kota'] ?? null,
            'province' => $row['provinsi'] ?? null,
            'postal_code' => $row['kode_pos'] ?? null,
            'npwp' => $row['npwp'] ?? null,
            'contact_person' => $row['kontak_person'] ?? null,
            'notes' => $row['catatan'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:255',
        ];
    }
}
