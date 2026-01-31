<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

/**
 * Lado A: Plano de Saúde Tradicional
 * Foco: Hospitais de Elite, Reembolso e Carência.
 */
Route::get('/saude', function () {
    return view('landing_tradicional');
});

/**
 * Lado B: Ecossistema Fully
 * Foco: Longevidade, Wearables e Recompensas.
 */
Route::get('/fully', function () {
    return view('landing_fully');
});

/**
 * Redirecionamento de Segurança
 * Se alguém cair no link puro (sem o /saude ou /fully), 
 * decidimos para onde enviar. Ex: Vou mandar para o Saude por enquanto.
 */
Route::get('/', function () {
    return redirect('/saude');
});

/**
 * Core da Máquina: Processamento e Sucesso
 */
Route::post('/capture-lead', [LeadController::class, 'store'])->name('lead.capture');

Route::get('/obrigado', function () {
    return view('thanks');
})->name('thanks');