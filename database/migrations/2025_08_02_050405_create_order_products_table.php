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
        Schema::create('order_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('product_id')->index();
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('order_no')->nullable();
            $table->text('product_size')->nullable();
            $table->string('quantity')->nullable();
            $table->enum('quantity_type', ['parcel', 'bundle'])->default('parcel');
            $table->string('piece')->nullable();
            $table->decimal('product_price', 10, 2)->default(0.00);
            $table->decimal('total_price', 10, 2)->default(0.00);
            $table->decimal('total_prodcut_discount', 10, 2)->default(0.00);
            $table->enum('discount_applicable' , ['yes' , 'no'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_products');
    }
};
