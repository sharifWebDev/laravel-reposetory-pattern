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
        Schema::create('product_brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 20);
            $table->foreignId('supplier_id')->nullable()->constrained('cs_suppliers', 'id')->nullOnDelete()->cascadeOnUpdate();
            $table->float('sequence', 8, 2)->nullable();
            $table->string('image', 255)->nullable();
            $table->date('release date')->nullable();
            $table->time('release time')->nullable();
            $table->boolean('is_active')->default(false);
            $table->index('code');
            $table->index('is_active');
            // $table->foreign('supplier_id')->references('id')->on('cs_suppliers');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_brands');
    }
};
