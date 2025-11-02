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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('salesman_id')->nullable();
            $table->text('products')->nullable();
            $table->decimal('total_discount', 10, 2)->default(0.00);
            $table->enum('discount_applicable' , ['yes' , 'no'])->nullable();
            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->enum('saler_type' , ['wholesaler', 'retailer'])->default('wholesaler');
            $table->string('full_name')->nullable();
            $table->string('company_name')->nullable();
            $table->text('company_address')->nullable();
            $table->string('company_state')->nullable();
            $table->string('company_city')->nullable();
            $table->text('other_address')->nullable();
            $table->string('other_state')->nullable();
            $table->string('other_city')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('expected_delivery_time')->nullable();
            $table->string('transportation_name')->nullable();
            $table->string('other_working_brand_name')->nullable();
            $table->string('volume')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('anniversary_date')->nullable();
            $table->enum('status', ['pending', 'dispatched', 'delivered' , 'cancelled'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
