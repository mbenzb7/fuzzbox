<?php

namespace App\Console\Commands;

use App\Models\Figure;
use Illuminate\Console\Command;

class ImportShopee extends Command
{
    protected $signature = 'shopee:import {file}';

    protected $description = 'นำเข้าสินค้าจากไฟล์ CSV ที่ export มาจาก Shopee';

    public function handle()
    {
        $file = $this->argument('file');

        if (! file_exists($file)) {
            $this->error("ไม่พบไฟล์: $file");
            return;
        }

        $handle = fopen($file, 'r');
        $rowNumber = 0;
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            // 1) ข้าม 6 แถวแรกของ Shopee
            if ($rowNumber <= 6) {
                continue;
            }

            // 2) ดึงค่าจากแต่ละคอลัมน์
            $productId     = $row[0];
            $productName   = $row[1];
            $variationId   = $row[2];
            $variationName = $row[3];
            $price         = (int) $row[6];
            $stock         = (int) $row[8];

            // ข้ามแถวว่าง
            if (empty($productId)) {
                continue;
            }

            // 3) สินค้า: หาจาก shopee_id → มีแล้วอัปเดต / ไม่มีก็สร้าง
            $figure = Figure::updateOrCreate(
                ['shopee_id' => $productId],
                ['name' => $productName, 'price' => $price]
            );

            // 4) ตัวเลือก: หลักการเดียวกัน
            $figure->variations()->updateOrCreate(
                ['shopee_id' => $variationId],
                [
                    'name'  => $variationName ?: null,
                    'price' => $price,
                    'stock' => $stock,
                ]
            );

            $imported++;
        }

        fclose($handle);

        // 5) สรุปราคาต่ำสุดและสต็อกรวมให้สินค้าแม่
        foreach (Figure::whereNotNull('shopee_id')->get() as $figure) {
            $figure->update([
                'price' => $figure->variations()->min('price'),
                'stock' => $figure->variations()->sum('stock'),
            ]);
        }

        $this->info("✅ นำเข้าเสร็จ: $imported ตัวเลือก จาก " . Figure::whereNotNull('shopee_id')->count() . ' สินค้า');
    }
}