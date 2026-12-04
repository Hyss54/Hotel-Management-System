<?php

use App\Services\HousekeepingLinenSetup;
use Database\Seeders\LaundryItemSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        HousekeepingLinenSetup::ensureTransactionColumns();
        HousekeepingLinenSetup::ensureLaundryPermissions();

        // Populate default linen & guest room items if missing
        (new LaundryItemSeeder())->run();
    }

    public function down(): void
    {
        Schema::table('inventory_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('inventory_transactions', 'room_id')) {
                $table->dropForeign(['room_id']);
                $table->dropColumn('room_id');
            }
            if (Schema::hasColumn('inventory_transactions', 'issue_date')) {
                $table->dropColumn('issue_date');
            }
            if (Schema::hasColumn('inventory_transactions', 'return_condition')) {
                $table->dropColumn('return_condition');
            }
        });
    }
};
