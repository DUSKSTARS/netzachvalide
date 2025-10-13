<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIfuclientToDgiFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dgi_factures', function (Blueprint $table) {
             $table->string('ifuclient')->nullable()->after('nom_client');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dgi_factures', function (Blueprint $table) {
           $table->dropColumn('ifuclient');
        });
    }
}
