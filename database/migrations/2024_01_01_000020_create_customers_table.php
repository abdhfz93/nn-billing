<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('customer_no')->unique()->nullable();
            $table->string('org_name');
            $table->string('billing_entity')->nullable();
            $table->string('industry')->nullable();
            $table->string('currency', 3)->default('SGD');
            $table->enum('status', ['draft', 'active', 'inactive', 'churned'])->default('draft');
            $table->enum('stage1_status', ['draft', 'complete'])->default('draft');
            $table->enum('stage2_status', ['draft', 'complete'])->default('draft');
            $table->enum('stage3_status', ['draft', 'complete'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
