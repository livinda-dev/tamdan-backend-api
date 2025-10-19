<?php

namespace Database\Seeders;

use App\Models\AssetType;
use Illuminate\Database\Seeder;

class AssetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = storage_path("data/seeders/setting/asset_types.json");
        $json = json_decode(file_get_contents($path), true);

        foreach ($json as $type) {
            AssetType::query()->updateOrCreate(
                [
                    'alias' => $type['alias'],
                ],
                [
                    'name' => $type['name'],
                    'is_enabled' => $type['is_enabled'],
                    'ordering' => $type['ordering'],
                ]
            );
        }
    }
}
