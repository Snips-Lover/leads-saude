<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Mail\NewLeadAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validação: Proteção total dos dados
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'age' => 'nullable|integer',
        ]);

        // 2. Instanciando o Lead com os dados validados
        $lead = new Lead($validatedData);
        
        // 3. IDENTIFICAÇÃO DO PRODUTO (A/B Testing)
        // Verificamos a URL de onde o formulário foi enviado
        $previousUrl = url()->previous();
        
        if (str_contains($previousUrl, '/fully')) {
            $lead->profile_type = 'fully';
        } elseif (str_contains($previousUrl, '/saude')) {
            $lead->profile_type = 'saude';
        } else {
            $lead->profile_type = 'indefinido';
        }

        // 4. Mágica do Rastreio de Tráfego (UTMs)
        $lead->utm_source   = $request->input('utm_source', 'direct'); 
        $lead->utm_medium   = $request->input('utm_medium', 'organic');
        $lead->utm_campaign = $request->input('utm_campaign', 'no_campaign');
        $lead->utm_content  = $request->input('utm_content');
        $lead->utm_term     = $request->input('utm_term');

        // 5. Metadata Técnica
        $lead->ip_address = $request->ip();
        $lead->user_agent = $request->header('User-Agent');
        
        // Perfilamento adicional por fonte
        if (str_contains(strtolower($lead->utm_source), 'linkedin')) {
            // Se for linkedin e não for fully, podemos reforçar o 'corporate'
            if ($lead->profile_type !== 'fully') $lead->profile_type = 'corporate';
        }

        // 6. Persistência no Banco de Dados
        $lead->save();

        // 7. Disparo do Alerta (Esmalteria Mode ON)
        try {
            Mail::to('rafael.economia@yahoo.com.br')->send(new NewLeadAlert($lead));
        } catch (\Exception $e) {
            Log::error("Erro no disparo do e-mail (Verificar SMTP Esmalteria): " . $e->getMessage());
        }

        // 8. Redirecionamento Dinâmico
        // Passamos o 'type' para a página de obrigado mudar o botão do Whats
        return redirect()->route('thanks', [
            'name' => $lead->name, 
            'type' => $lead->profile_type
        ]);
    }
}