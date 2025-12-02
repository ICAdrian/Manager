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
        Schema::create('employees_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId("employee_id")->constrained()->onDelete("cascade");
            $table->date("payment_date");
            $table->decimal("amount", 10, 2);
            $table->decimal("hours_paid", 8, 2)->default(0);
            $table->enum("payment_method", ["cash", "transfer", "check"])->default("cash");
            $table->text("notes")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_payments');
    }
};
