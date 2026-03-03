<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            if (Schema::hasColumn('listings', 'item_type_id')) {
                try { $table->dropForeign(['item_type_id']); } catch (\Throwable $e) {}
                try { $table->dropColumn('item_type_id'); } catch (\Throwable $e) {}
            }

            if (!Schema::hasColumn('listings', 'offer_type')) {

                $table->enum('offer_type', ['sell','free', 'change'])->default('sell')->after('title');
            }
        });

        Schema::dropIfExists('item_types');
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            if (Schema::hasColumn('listings', 'offer_type')) {
                $table->dropColumn('offer_type');
            }
        });

    }
};
