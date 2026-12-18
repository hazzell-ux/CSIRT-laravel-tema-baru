<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incident_reports', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->date('tanggal')->index();
            $t->string('instansi');
            $t->string('jenis', 150);
            $t->string('prioritas', 2);
            $t->string('tlp', 12)->nullable();
            $t->string('status', 12)->default('pending')->index();
            $t->text('kronologi')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamps();
        });
        Schema::create('alerts', function (Blueprint $t) {
            $t->id();
            $t->string('slug', 80)->unique();
            $t->string('kategori', 120);
            $t->string('severity', 10)->default('sedang');
            $t->string('title', 300);
            $t->text('summary');
            $t->text('mitigasi')->nullable();
            $t->string('image_url', 600)->nullable();
            $t->string('icon', 40)->nullable();
            $t->date('published_at')->nullable();
            $t->timestamps();
        });
        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('kategori', 20)->index();
            $t->string('title', 300);
            $t->text('summary');
            $t->string('source', 120)->nullable();
            $t->string('url', 600)->nullable();
            $t->string('image_url', 600)->nullable();
            $t->string('icon', 40)->nullable();
            $t->string('date_label', 60)->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
        Schema::create('forum_threads', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 150);
            $t->string('instansi', 200);
            $t->string('email', 200);
            $t->string('kategori', 120);
            $t->string('judul', 300);
            $t->text('isi');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['forum_threads', 'articles', 'alerts', 'incident_reports'] as $tb) Schema::dropIfExists($tb);
    }
};
