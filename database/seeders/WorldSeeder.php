<?php

namespace Database\Seeders;

use App\World\Data\WorldDataset;
use App\World\Data\WorldDataSynchronizer;
use Illuminate\Database\Seeder;

class WorldSeeder extends Seeder
{
    public function run(WorldDataSynchronizer $synchronizer, WorldDataset $dataset): void
    {
        $synchronizer->sync($dataset);

        $this->command?->info('World data updated without deleting existing records.');
    }
}
