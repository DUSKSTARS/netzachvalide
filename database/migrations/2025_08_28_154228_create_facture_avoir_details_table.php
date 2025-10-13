<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facture_avoir_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facture_avoir_id');
            $table->string('nom_produit');
            $table->string('categorie')->nullable();
            $table->string('taxGroup')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('quantity', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('facture_avoir_id')->references('id')->on('facture_avoir')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facture_avoir_details');
    }
};
