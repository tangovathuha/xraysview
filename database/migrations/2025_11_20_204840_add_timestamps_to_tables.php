<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->timestamps();
        });

        Schema::table('examinations', function (Blueprint $table) {
            $table->timestamps();
        });

        Schema::table('procedures', function (Blueprint $table) {
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropTimestamps();
        });

        Schema::table('examinations', function (Blueprint $table) {
            $table->dropTimestamps();
        });

        Schema::table('procedures', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
