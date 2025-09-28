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
        Schema::table("push_notifications", function (Blueprint $table) {
            $table->integer("is_scheduled")?->default(0)->nullable();
            $table->timestamp("scheduled_at")->nullable();
            $table->timestamp("delivered_at")->nullable();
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
