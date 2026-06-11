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
    Schema::table('medecins', function (Blueprint $table) {
        $table->json('horaires_disponibles')->nullable()->after('prix_consultation');
    });
}

public function down(): void
{
    Schema::table('medecins', function (Blueprint $table) {
        $table->dropColumn('horaires_disponibles');
    });
}
};
