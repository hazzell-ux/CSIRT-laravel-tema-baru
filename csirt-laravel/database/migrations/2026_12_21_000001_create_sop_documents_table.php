<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sop_documents', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 30);
            $t->string('judul', 200);
            $t->string('deskripsi', 300)->nullable();
            $t->string('halaman', 10)->index();
            $t->string('file', 300);
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('sop_documents'); }
};
