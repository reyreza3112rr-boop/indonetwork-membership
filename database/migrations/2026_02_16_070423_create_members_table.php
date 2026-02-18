<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('members', function (Blueprint $table) {
        $table->id();

        $table->foreignId('perusahaan_id')->constrained('perusahaans')->onDelete('cascade');
        $table->foreignId('membership_type_id')->constrained('membership_types')->onDelete('cascade');

        $table->date('tanggal_mulai');
        $table->date('tanggal_selesai');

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
        Schema::dropIfExists('members');
    }
}
