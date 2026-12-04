<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CityLinkSeeder extends Seeder
{
    /** Menautkan hotel dan armada yang hanya punya nama kota ke kota master. */
    public function run(): void
    {
        foreach (['hotels', 'vehicles'] as $table) {
            DB::table($table)->whereNull('city_id')->get(['id', 'city'])->each(function ($row) use ($table) {
                if (blank($row->city)) {
                    return;
                }

                $city = City::whereRaw('LOWER(name) = ?', [mb_strtolower(trim($row->city))])->first()
                    ?? City::create(['name' => trim($row->city)]);

                DB::table($table)->where('id', $row->id)->update(['city_id' => $city->id, 'city' => $city->name]);
            });
        }
    }
}