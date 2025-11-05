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
        Schema::create('karywans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug');
            $table->string('email')->unique();
            $table->integer('usia');
            $table->text('alamat');
            $table->text('profile');
            $table->text('avatar')->nullable();
            $table->foreignId('status_id')->constrained(
                table: 'statuses', indexName: 'statuses_karyawans_id'
            );
            $table->foreignId('jabatan_id')->constrained(
                table: 'jabatans', indexName: 'jabatans_karyawans_id'
            );
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karywans');
    }
};
