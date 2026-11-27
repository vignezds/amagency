<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('catalog_mode', 20)->default('selected')->after('address')->index();
            $table->foreignId('default_quantity_type_id')
                ->nullable()
                ->after('catalog_mode')
                ->constrained('quantity_types')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropConstrainedForeignId('default_quantity_type_id');
            $table->dropColumn('catalog_mode');
        });
    }
};
