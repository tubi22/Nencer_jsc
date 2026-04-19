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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->integer('storage_id');
            $table->integer('category_id');
            $table->integer('total_price');
            $table->integer('quantity')-> default(0);
            $table->String('note',255)->nullable();
            $table->timestamp('delivery_date')->nullable();
            $table->integer('type')->default(1);
            $table->integer('user_id');
            $table->String('image')->nullable();
            $table->String('name',255);
            $table->integer('logistics_provider_id');
            $table->integer('status')->default(0);
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
