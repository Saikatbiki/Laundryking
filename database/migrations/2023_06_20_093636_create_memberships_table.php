<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembershipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->string('membership_name')->nullable();
            $table->integer('min_price');
            $table->integer('max_price');
            $table->integer('discount_type')->default('0');
            $table->integer('discount')->default('0');
            $table->integer('express_fee')->default('0');
            $table->integer('delivery_fee')->default('0');
            $table->string('icon')->nullable();
            $table->integer('is_active')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('memberships');
    }
}
