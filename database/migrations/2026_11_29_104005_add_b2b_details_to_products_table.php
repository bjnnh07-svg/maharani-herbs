<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'category')) {
                $table->string('category')->default('Herbal Oil & Body Care')->after('name');
            }
            if (!Schema::hasColumn('products', 'ingredients')) {
                $table->text('ingredients')->nullable()->after('description');
            }
            if (!Schema::hasColumn('products', 'benefits')) {
                $table->text('benefits')->nullable()->after('ingredients');
            }
            if (!Schema::hasColumn('products', 'directions')) {
                $table->text('directions')->nullable()->after('benefits');
            }
            if (!Schema::hasColumn('products', 'net_weight')) {
                $table->string('net_weight')->nullable()->after('directions');
            }
            if (!Schema::hasColumn('products', 'packaging_info')) {
                $table->string('packaging_info')->nullable()->after('net_weight');
            }
            if (!Schema::hasColumn('products', 'specifications')) {
                $table->text('specifications')->nullable()->after('packaging_info');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {$table->dropColumn([
                'category', 'ingredients', 'benefits',
                'directions', 'net_weight', 'packaging_info', 'specifications'
            ]);
        });
    }
};
