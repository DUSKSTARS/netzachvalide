<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDgiFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dgi_factures', function (Blueprint $table) {
            $table->id();
            $table->string('nom_client');
            $table->string('numero_client');
            $table->string('operator');
            $table->string('total');
            $table->string('tva');
            $table->string('totalHt');
            $table->string('code_MeCeF_DGI');
            $table->string('nim');
            $table->string('counters');
            $table->string('date_time');
            $table->string('qr_code');
            $table->string('type_facture');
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
        Schema::dropIfExists('dgi_factures');
    }
}
