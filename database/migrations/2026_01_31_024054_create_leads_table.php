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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            
            // Dados de Identificação (O "User Profile")
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone'); // WhatsApp para o fechamento
            
            // Qualificação Técnica (O "System Check")
            $table->integer('age')->nullable();
            $table->string('current_plan')->nullable(); // Onde ele está "hospedado" hoje
            $table->string('profile_type')->default('geek'); // 'geek', 'corporate', 'mixed'
            $table->enum('status', ['new', 'contacted', 'converted', 'disqualified'])->default('new');
            
            // Growth & Tracking (O "Insider Info")
            // Obrigatório para validar sua comissão e medir ROI de cada criativo
            $table->string('utm_source')->nullable();   // Ex: facebook, google, linkedin
            $table->string('utm_medium')->nullable();   // Ex: cpc, story, bio
            $table->string('utm_campaign')->nullable(); // Ex: faria_lima_vs_geek
            $table->string('utm_content')->nullable();  // Ex: ad_dark_mode_01
            $table->string('utm_term')->nullable();     // Keywords específicas
            
            // Metadata para auditoria
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
            $table->softDeletes(); // Proteção contra "data loss" acidental
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};