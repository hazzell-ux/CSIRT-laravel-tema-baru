<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 150);
            $t->string('jabatan', 150)->nullable();
            $t->string('foto', 300)->nullable();
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('team_members'); }
};
