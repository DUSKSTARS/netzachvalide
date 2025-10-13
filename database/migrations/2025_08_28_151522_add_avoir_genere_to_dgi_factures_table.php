<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAvoirGenereToDgiFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('dgi_factures', function (Blueprint $table) {
        $table->boolean('avoir_genere')->default(false)->after('type_facture');
    });
}

public function down()
{
    Schema::table('dgi_factures', function (Blueprint $table) {
        $table->dropColumn('avoir_genere');
    });
}

}
