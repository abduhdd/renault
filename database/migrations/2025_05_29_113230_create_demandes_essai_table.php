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
        Schema::create('demandes_essai', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 255);
            $table->string('email', 255);
            $table->string('telephone', 20)->nullable();
            $table->foreignId('vehicule_id')
                  ->constrained('vehicules')
                  ->onDelete('cascade');
            $table->date('date_souhaitee');
            $table->text('commentaire')->nullable();
            $table->timestamp('date_demande')->useCurrent();
            $table->boolean('confirmee')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes_essai');
    }
};