<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quase lá! | @if(request('type') == 'fully') Fully @else Saúde Premium @endif</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #0D1117; color: #E6EDF3; font-family: 'Inter', sans-serif; }
        .vh-100-center { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-thanks { background-color: #161B22; border: 1px solid #30363D; border-radius: 20px; max-width: 500px; width: 100%; padding: 40px; text-align: center; }
        .btn-whatsapp { background-color: #25D366; color: white; font-weight: 800; border: none; padding: 18px 30px; border-radius: 12px; text-decoration: none; display: inline-block; transition: 0.3s; font-size: 1.1rem; }
        .btn-whatsapp:hover { background-color: #128C7E; transform: scale(1.05); color: white; box-shadow: 0 0 20px rgba(37, 211, 102, 0.4); }
        .text-gradient { background: linear-gradient(90deg, #58a6ff, #bc8cff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body>
    <div class="container vh-100-center">
        <div class="card-thanks shadow-lg">
            <i class="bi bi-patch-check-fill text-gradient" style="font-size: 4.5rem;"></i>
            
            <h2 class="mt-4 fw-bold">Solicitação Recebida!</h2>
            
            <p class="text-secondary mb-4">
                Olá <strong>{{ request('name', 'visitante') }}</strong>, @if(request('type') == 'fully') seu perfil para o ecossistema Fully está sendo validado. @else nosso sistema já está gerando seu comparativo personalizado. @endif
            </p>
            
            <div class="p-3 mb-4" style="background: rgba(88, 166, 255, 0.05); border-radius: 10px; border: 1px dashed #30363D;">
                @if(request('type') == 'fully')
                    <p class="mb-0 small text-secondary">Para ativar sua conta, conectar seus dispositivos e conhecer as <strong>recompensas</strong>, clique abaixo:</p>
                @else
                    <p class="mb-0 small text-secondary">Para receber as <strong>tabelas de preços</strong> agora e tirar dúvidas sobre hospitais, clique abaixo:</p>
                @endif
            </div>
            
            @php
                // Definição da mensagem automática do WhatsApp baseada na rota
                $message = (request('type') == 'fully') 
                    ? "Olá! Acabei de me cadastrar no site e quero ativar meu ecossistema Fully para ganhar recompensas com minhas metas de saúde."
                    : "Olá! Acabei de solicitar o comparativo de saúde no site e gostaria de receber as tabelas e falar com um especialista.";
                
                $url_wa = "https://wa.me/5511975098145?text=" . urlencode($message);
            @endphp

            <a href="{{ $url_wa }}" class="btn-whatsapp w-100">
                <i class="bi bi-whatsapp"></i> 
                @if(request('type') == 'fully') CONHECER MINHAS RECOMPENSAS @else RECEBER TABELAS AGORA @endif
            </a>
            
            <p class="mt-4 x-small text-muted" style="font-size: 0.75rem;">
                <i class="bi bi-clock-history"></i> Tempo médio de resposta: 5 minutos.
            </p>
        </div>
    </div>
</body>
</html>