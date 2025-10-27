<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kasirs = User::role('kasir')->get();
        $products = Product::all();
        $paymentMethods = ['tunai', 'debit', 'kredit', 'qris', 'transfer'];
        $tableNumbers = ['1', '2', '3', '4', '5', '6', '7', '8', null, null]; // beberapa tanpa meja

        // Generate 20 transaksi
        for ($i = 0; $i < 20; $i++) {
            // Random date dalam 7 hari terakhir
            $daysAgo = rand(0, 6);
            $date = Carbon::now()->subDays($daysAgo);

            $kasir = $kasirs->random();
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            $tableNumber = $tableNumbers[array_rand($tableNumbers)];

            // Random jam operasional (08:00 - 21:00)
            $hour = rand(8, 21);
            $minute = rand(0, 59);
            $transactionTime = $date->copy()->setTime($hour, $minute);

            // Random 1-5 item per transaksi
            $itemCount = rand(1, 5);
            $selectedProducts = $products->random(min($itemCount, $products->count()));

            $subtotal = 0;
            $items = [];

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $itemSubtotal = $product->price * $quantity;
                $subtotal += $itemSubtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // Hitung tax dan total
            $tax = $subtotal * 0.10;
            $total = $subtotal + $tax;

            // Payment amount (exact atau lebih)
            $paymentAmount = $paymentMethod === 'cash'
                ? (ceil($total / 1000) * 1000) // bulatkan ke atas untuk cash
                : $total; // exact untuk non-cash

            $change = $paymentAmount - $total;

            // Buat transaksi
            $transaction = Transaction::create([
                'user_id' => $kasir->id,
                'table_number' => $tableNumber,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'payment_amount' => $paymentAmount,
                'change_amount' => $change,
                'payment_method' => $paymentMethod,
                'notes' => rand(0, 10) > 7 ? 'Pedas sedang' : null, // 30% ada notes
                'created_at' => $transactionTime,
                'updated_at' => $transactionTime,
            ]);

            // Buat transaction items
            foreach ($items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_price' => $item['product_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => $transactionTime,
                    'updated_at' => $transactionTime,
                ]);
            }
        }

        $this->command->info('Generated ' . Transaction::count() . ' transactions successfully!');
    }
}
