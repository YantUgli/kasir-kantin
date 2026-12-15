<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DemoTransaksiSeeder extends Seeder
{
    private const DAYS = 7;

    public function run(): void
    {
        $userId = User::value('id');
        $products = Product::all()->keyBy('id');

        if ($products->isEmpty()) {
            return;
        }

        // Data selalu sama setiap kali seeding.
        mt_srand(2026);

        $seq = 0;

        DB::transaction(function () use ($products, $userId, &$seq) {
            for ($daysAgo = self::DAYS - 1; $daysAgo >= 0; $daysAgo--) {
                $day = Carbon::today()->subDays($daysAgo);

                // Pertengahan minggu: contoh stok masuk dari belanja grosir.
                if ($daysAgo === 3) {
                    $this->restock($products, $day->copy()->setTime(6, 30), $userId);
                }

                $count = mt_rand(8, 14);
                $times = [];
                for ($i = 0; $i < $count; $i++) {
                    $times[] = $day->copy()->setTime(mt_rand(7, 15), mt_rand(0, 59), mt_rand(0, 59));
                }
                sort($times);

                foreach ($times as $time) {
                    // Jangan membuat transaksi di masa depan.
                    if ($time->isFuture()) {
                        $time = now()->subMinutes(mt_rand(1, 30));
                    }

                    $this->sell($products, $time, $userId, ++$seq);
                }
            }
        });
    }

    private function sell($products, Carbon $time, ?int $userId, int $seq): void
    {
        $lines = [];
        $total = 0;

        foreach ($products->random(mt_rand(1, 4)) as $product) {
            $qty = mt_rand(1, 3);

            if ($product->stock < $qty) {
                continue;
            }

            $lines[] = [$product, $qty];
            $total += $product->selling_price * $qty;
        }

        if (! $lines) {
            return;
        }

        $paid = (int) (ceil($total / 5000) * 5000);

        $transaction = new Transaction();
        $transaction->forceFill([
            'invoice_number' => 'TRX-' . $time->format('YmdHis') . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
            'total_amount' => $total,
            'paid_amount' => $paid,
            'change_amount' => $paid - $total,
            'payment_method' => 'cash',
            'user_id' => $userId,
            'transaction_date' => $time,
            'created_at' => $time,
            'updated_at' => $time,
        ])->save();

        foreach ($lines as [$product, $qty]) {
            $item = new TransactionItem();
            $item->forceFill([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => $qty,
                'price' => $product->selling_price,
                'subtotal' => $product->selling_price * $qty,
                'created_at' => $time,
                'updated_at' => $time,
            ])->save();

            $this->move($product, 'out', $qty, 'Penjualan ' . $transaction->invoice_number, $time, $userId);
        }
    }

    private function restock($products, Carbon $time, ?int $userId): void
    {
        foreach ($products->whereIn('code', ['SN004', 'MN006', 'RK004', 'AT004']) as $product) {
            // Sebagian barang sengaja tidak diisi ulang agar ada contoh stok menipis.
            if (in_array($product->code, ['RK004', 'AT004'], true)) {
                continue;
            }

            $this->move($product, 'in', 24, 'Belanja grosir', $time, $userId);
        }
    }

    private function move(Product $product, string $type, int $qty, string $description, Carbon $time, ?int $userId): void
    {
        $before = $product->stock;
        $after = $type === 'in' ? $before + $qty : $before - $qty;

        $product->stock = $after;
        $product->save();

        $movement = new StockMovement();
        $movement->forceFill([
            'product_id' => $product->id,
            'type' => $type,
            'quantity' => $qty,
            'stock_before' => $before,
            'stock_after' => $after,
            'description' => $description,
            'user_id' => $userId,
            'created_at' => $time,
            'updated_at' => $time,
        ])->save();
    }
}
