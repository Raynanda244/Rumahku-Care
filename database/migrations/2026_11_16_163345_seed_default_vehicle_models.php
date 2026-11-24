<?php

use App\Models\VehicleModel;
use Database\Seeders\VehicleModelSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (VehicleModel::count() === 0) {
            (new VehicleModelSeeder)->run();
        }
    }

    public function down(): void
    {
        // Data seeding migration, no rollback needed
    }
};
