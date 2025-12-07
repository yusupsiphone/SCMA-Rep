<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Purchase;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    //use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Item::create([
            'code' => 'MOB',
            'name' => 'Mobil',
            'uom' => 'Unit',    
            'price' => 20000]);
        Item::create([
            'code' => 'MOT',
            'name' => 'Motor',
            'uom' => 'Unit',    
            'price' => 10000]);    
        Item::create([
            'code' => 'SPD',
            'name' => 'Sepeda',
            'uom' => 'Unit',    
            'price' => 5000]);    
        Item::create([
            'code' => 'BCK',
            'name' => 'Becak',
            'uom' => 'Unit',    
            'price' => 2000]);    

        Vendor::create([
            'code' => 'V01',
            'name' => 'BERDIKARI',
            'address' => 'Surabaya']);
        Vendor::create([
            'code' => 'V02',
            'name' => 'LANCAR JAYA',
            'address' => 'Jakarta']);    
        Vendor::create([
            'code' => 'V03',
            'name' => 'BERKAT LANCAR',
            'address' => 'Semarang']);    

        Purchase::create([
            'date' => '2025-12-01',
            'no' => '00001',
            'vendor_id' => 1,    
            'item_id' => 1,
            'qty' => 1,
            'price' => 20000,
            'total' => 20000]);    
        Purchase::create([
            'date' => '2025-12-02',
            'no' => '00002',
            'vendor_id' => 2,    
            'item_id' => 2,
            'qty' => 3,
            'price' => 10000,
            'total' => 30000]);    


    }
}
