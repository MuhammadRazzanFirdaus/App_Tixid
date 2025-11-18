<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    private int $rowNumber = 0;

    public function collection()
    {
        return User::select('name', 'email', 'role', 'created_at')
            ->whereIn('role',['admin','staff'])
            ->orderBy('role', 'asc') // diurutkan berdasarkan role (a-z)
            ->get();
    }

    public function map($user): array
    {
        $this->rowNumber++;

        $roleFormatted = '';
        if ($user->role === 'admin') {
            $roleFormatted = 'ADMIN';
        } elseif ($user->role === 'staff') {
            $roleFormatted = 'STAFF';
        } elseif($user->role === 'user') {
            $roleFormatted = 'USER';
        }

        $joinDate = '-';
        if ($user->created_at) {
            $joinDate = $user->created_at->format('d-m-Y');
        }

        return [
            $this->rowNumber,
            $user->name,
            $user->email,
            $roleFormatted,
            $joinDate,
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Role',
            'Tanggal Bergabung',
        ];
    }
}
