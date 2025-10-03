<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_paused')->default(false);
            $table->boolean('show_on_tinder')->default(true);
            $table->integer('super_likes_remaining')->default(0);
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_paused', 'show_on_tinder', 'super_likes_remaining']);
        });
    }
};
