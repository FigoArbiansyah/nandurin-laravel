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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('current_stock', 14, 4)->default(0)->change();
        });

        Schema::table('stock_in_details', function (Blueprint $table) {
            $table->foreignId('uom_id')->nullable()->after('product_id')->constrained('units_of_measure')->restrictOnDelete();
            $table->decimal('conversion_factor', 15, 6)->default(1)->after('qty');
            $table->decimal('base_qty', 14, 4)->default(0)->after('conversion_factor');
        });

        Schema::table('stock_out_details', function (Blueprint $table) {
            $table->foreignId('uom_id')->nullable()->after('product_id')->constrained('units_of_measure')->restrictOnDelete();
            $table->decimal('conversion_factor', 15, 6)->default(1)->after('qty');
            $table->decimal('base_qty', 14, 4)->default(0)->after('conversion_factor');
        });

        $productUoms = DB::table('products')->pluck('uom_id', 'id');

        foreach (['stock_in_details', 'stock_out_details'] as $table) {
            DB::table($table)->orderBy('id')->chunkById(100, function ($rows) use ($table, $productUoms) {
                foreach ($rows as $row) {
                    DB::table($table)
                        ->where('id', $row->id)
                        ->update([
                            'uom_id' => $productUoms[$row->product_id] ?? null,
                            'conversion_factor' => 1,
                            'base_qty' => $row->qty,
                        ]);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_out_details', function (Blueprint $table) {
            $table->dropConstrainedForeignId('uom_id');
            $table->dropColumn(['conversion_factor', 'base_qty']);
        });

        Schema::table('stock_in_details', function (Blueprint $table) {
            $table->dropConstrainedForeignId('uom_id');
            $table->dropColumn(['conversion_factor', 'base_qty']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->decimal('current_stock', 12, 2)->default(0)->change();
        });
    }
};
