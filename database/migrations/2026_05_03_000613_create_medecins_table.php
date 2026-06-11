<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medecins', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('specialite_id')
                ->constrained('specialites')
                ->cascadeOnDelete();

            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->text('bio')->nullable();
            $table->decimal('prix_consultation', 8, 2)->default(0);
            $table->boolean('actif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medecins');
    }
};