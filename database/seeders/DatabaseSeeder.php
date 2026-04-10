<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff User',
                'password' => bcrypt('password'),
                'role' => 'staff',
            ]
        );

        Client::factory(15)->create();

        $invoices = Invoice::factory(30)->create();

        foreach ($invoices as $invoice) {
            $items = InvoiceItem::factory(rand(2, 5))->make();

            $subtotal = 0;

            foreach ($items as $item) {
                $subtotal += $item->total;
            }

            $tax = rand(0, 100);
            $discount = rand(0, 50);
            $total = max($subtotal + $tax - $discount, 0);

            $invoice->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $invoice->items()->create([
                    'item_name' => $item->item_name,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->total,
                ]);
            }

            $paymentChance = rand(1, 100);

            if ($paymentChance <= 30) {
                //
            } elseif ($paymentChance <= 70) {
                $maxPartialAmount = max((int) floor($total - 1), 1);

                $invoice->payments()->create([
                    'amount' => rand(1, $maxPartialAmount),
                    'payment_date' => now()->subDays(rand(0, 20))->format('Y-m-d'),
                    'payment_method' => collect(['Cash', 'Bank Transfer', 'Card'])->random(),
                    'reference' => strtoupper(fake()->bothify('PAY-####??')),
                    'notes' => fake()->sentence(),
                ]);
            } else {
                $invoice->payments()->create([
                    'amount' => $total,
                    'payment_date' => now()->subDays(rand(0, 20))->format('Y-m-d'),
                    'payment_method' => collect(['Cash', 'Bank Transfer', 'Card'])->random(),
                    'reference' => strtoupper(fake()->bothify('PAY-####??')),
                    'notes' => fake()->sentence(),
                ]);
            }

            $invoice->refreshStatus();
        }
    }
}