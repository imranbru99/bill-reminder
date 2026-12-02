<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bill_dues', function (Blueprint $table) {
            $table->id();
            $table->string('bill');
            $table->date('due_on')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('paid')->default(false);
            $table->string('account');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bill_dues');
    }
};
