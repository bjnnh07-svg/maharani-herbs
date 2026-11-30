<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();$table->string('inquiry_type'); // General, Wholesale, Distributor, Export, Product Inquiry
            $table->string('full_name');$table->string('company_name')->nullable();
            $table->string('email');$table->string('whatsapp')->nullable();
            $table->string('country')->nullable();$table->string('product_interest')->nullable();
            $table->text('message');$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
