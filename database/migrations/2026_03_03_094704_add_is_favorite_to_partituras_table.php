<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('partituras', function (Blueprint $table) {
        $table->boolean('is_favorite')->default(false)->after('tipo_partitura_id');
    });
}

public function down(): void
{
    Schema::table('partituras', function (Blueprint $table) {
        $table->dropColumn('is_favorite');
    });
}
};
