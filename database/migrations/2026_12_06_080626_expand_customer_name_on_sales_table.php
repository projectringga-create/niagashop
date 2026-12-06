<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('customer_name', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (
            DB::table('sales')
                ->whereRaw('CHAR_LENGTH(customer_name) > 150')
                ->exists()
        ) {
            throw new \RuntimeException(
                'Kolom tidak dapat diperkecil karena terdapat nama pembeli lebih dari 150 karakter.'
            );
        }

        Schema::table('sales', function (Blueprint $table) {
            $table->string('customer_name', 150)->change();
        });
    }
};
