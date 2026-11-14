<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('cost_price', 15, 2)->default(0)->after('min_stock');
            $table->decimal('last_purchase_price', 15, 2)->default(0)->after('cost_price');
        });

        Schema::table('stock_ins', function (Blueprint $table) {
            $table->decimal('total_amount', 15, 2)->default(0)->after('date');
        });

        Schema::table('stock_in_details', function (Blueprint $table) {
            $table->decimal('unit_price', 15, 2)->default(0)->after('qty');
            $table->decimal('subtotal', 15, 2)->default(0)->after('unit_price');
        });

        Schema::table('stock_outs', function (Blueprint $table) {
            $table->decimal('total_cost', 15, 2)->default(0)->after('date');
        });

        Schema::table('stock_out_details', function (Blueprint $table) {
            $table->decimal('unit_cost', 15, 2)->default(0)->after('qty');
            $table->decimal('subtotal_cost', 15, 2)->default(0)->after('unit_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_out_details', function (Blueprint $table) {
            $table->dropColumn(['unit_cost', 'subtotal_cost']);
        });

        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropColumn('total_cost');
        });

        Schema::table('stock_in_details', function (Blueprint $table) {
            $table->dropColumn(['unit_price', 'subtotal']);
        });

        Schema::table('stock_ins', function (Blueprint $table) {
            $table->dropColumn('total_amount');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['cost_price', 'last_purchase_price']);
        });
    }
};
