<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Seed default student demo account matching SakuKampus UI mockups.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'mahasiswa@kampus.ac.id'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password123'),
                'monthly_budget' => 2000000,
            ]
        );

        if ($user->transactions()->exists()) {
            return;
        }

        $monthStart = Carbon::now('Asia/Jakarta')->startOfMonth();

        $samples = [
            [
                'day_offset' => 0,
                'category' => 'Kiriman Ortu',
                'type' => Transaction::TYPE_INCOME,
                'amount' => 2000000,
                'note' => 'Transfer uang saku bulanan',
            ],
            [
                'day_offset' => 4,
                'category' => 'Sewa Kos',
                'type' => Transaction::TYPE_EXPENSE,
                'amount' => 1300000,
                'note' => 'Pembayaran kamar kos '.$monthStart->locale('id')->translatedFormat('F'),
            ],
            [
                'day_offset' => 9,
                'category' => 'Kuota & Pulsa',
                'type' => Transaction::TYPE_EXPENSE,
                'amount' => 90000,
                'note' => 'Paket internet bulanan 30GB',
            ],
            [
                'day_offset' => 11,
                'category' => 'Freelance Desain',
                'type' => Transaction::TYPE_INCOME,
                'amount' => 500000,
                'note' => 'Poster acara seminar himpunan',
            ],
            [
                'day_offset' => 13,
                'category' => 'Print Tugas',
                'type' => Transaction::TYPE_EXPENSE,
                'amount' => 35000,
                'note' => 'Cetak & jilid laporan praktikum',
            ],
            [
                'day_offset' => 14,
                'category' => 'Makan Siang',
                'type' => Transaction::TYPE_EXPENSE,
                'amount' => 25000,
                'note' => 'Warteg depan gerbang kampus',
            ],
        ];

        $maxOffset = max(0, $monthStart->daysInMonth - 1);

        foreach ($samples as $item) {
            $date = $monthStart->copy()->addDays(min($item['day_offset'], $maxOffset));

            $user->transactions()->create([
                'type' => $item['type'],
                'category' => $item['category'],
                'amount' => $item['amount'],
                'transaction_date' => $date->toDateString(),
                'note' => $item['note'],
            ]);
        }
    }
}
