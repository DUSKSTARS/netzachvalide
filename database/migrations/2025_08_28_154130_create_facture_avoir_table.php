<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facture_avoir', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dgi_facture_id')->nullable(); // lien avec DgiFacture
            $table->string('nom_client');
            $table->string('numero_client')->nullable();
            $table->string('ifuclient')->nullable();
            $table->string('operator')->nullable();
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('tva', 15, 2)->default(0);
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->string('code_MeCeF_DGI')->nullable();
            $table->string('nim')->nullable();
            $table->string('counters')->nullable();
            $table->dateTime('date_time')->nullable();
            $table->text('qr_code')->nullable();
            $table->timestamps();

            $table->foreign('dgi_facture_id')->references('id')->on('dgi_factures')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facture_avoir');
    }
};
