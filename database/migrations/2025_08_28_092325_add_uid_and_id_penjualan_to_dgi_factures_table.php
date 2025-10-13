<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('dgi_factures', function (Blueprint $table) {
            $table->unsignedInteger('id_penjualan')->after('id')->nullable();
            $table->string('uid')->after('type_facture')->nullable();

            // 🔗 clé étrangère vers penjualan
            $table->foreign('id_penjualan')
                  ->references('id_penjualan')
                  ->on('penjualan')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('dgi_factures', function (Blueprint $table) {
            $table->dropForeign(['id_penjualan']);
            $table->dropColumn(['id_penjualan', 'uid']);
        });
    }
};
