<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saúde Premium | Comparativo de Planos 2026</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #0D1117;
            --bg-card: #161B22;
            --border-color: #30363D;
            --text-primary: #E6EDF3;
            --text-secondary: #8B949E;
            --accent-blue: #58a6ff;
            --accent-green: #238636;
        }

        body { 
            background-color: var(--bg-main); 
            color: var(--text-primary); 
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .vh-100-center {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .text-gradient { 
            background: linear-gradient(90deg, var(--accent-blue), #bc8cff); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
        }

        .card-dark { 
            background-color: var(--bg-card); 
            border: 1px solid var(--border-color); 
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.6);
        }

        /* --- DESTAQUE DO CABEÇALHO DO FORMULÁRIO --- */
        .card-header-title {
            color: #FFFFFF !important;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .card-subtitle {
            color: #ADB5BD !important; /* Cinza claro nítido para o subtítulo */
            font-size: 0.95rem;
        }

        /* --- AJUSTE DE CONTRASTE NOS LABELS --- */
        .card-dark label {
            color: #FFFFFF !important; /* Branco puro para leitura total */
            font-weight: 700;
            margin-bottom: 8px;
            display: block;
            letter-spacing: 0.5px;
            font-size: 0.8rem;
        }

        .form-control { 
            background-color: var(--bg-main); 
            border: 1px solid var(--border-color); 
            color: white; 
            padding: 0.85rem 1rem;
            transition: all 0.2s ease-in-out;
        }

        .form-control:focus { 
            background-color: var(--bg-main); 
            color: white; 
            border-color: var(--accent-blue); 
            box-shadow: 0 0 0 3px rgba(88, 166, 255, 0.2); 
            outline: none;
        }

        .form-control::placeholder {
            color: #484f58;
            font-size: 0.9rem;
        }

        .btn-upgrade { 
            background-color: var(--accent-green); 
            border: none; 
            font-weight: 800; 
            color: white;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 8px;
        }

        .btn-upgrade:hover { 
            background-color: #2ea043; 
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(35, 134, 54, 0.4);
        }

        .feature-icon {
            color: var(--accent-blue);
            margin-right: 15px;
            font-size: 1.4rem;
            background: rgba(88, 166, 255, 0.1);
            padding: 8px;
            border-radius: 10px;
        }

        .badge-status {
            background-color: rgba(88, 166, 255, 0.1);
            color: var(--accent-blue);
            border: 1px solid rgba(88, 166, 255, 0.3);
            font-size: 0.75rem;
            padding: 6px 14px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .list-item { transition: 0.3s; }
        .list-item:hover { transform: translateX(5px); }
    </style>
</head>
<body>

<div class="container vh-100-center">
    <div class="row w-100 justify-content-between align-items-center py-5">
        
        <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
            <span class="badge-status mb-3">Tabelas Atualizadas 2026</span>
            <h1 class="display-3 fw-bolder">O plano de saúde ideal para seu <span class="text-gradient">estilo de vida.</span></h1>
            <p class="lead text-secondary mt-3 pe-lg-5">
                Compare as melhores operadoras em poucos segundos. Encontre hospitais de elite e o melhor custo-benefício para você ou sua empresa.
            </p>
            
            <div class="mt-4">
                <div class="d-flex align-items-center mb-4 justify-content-center justify-content-lg-start list-item">
                    <i class="bi bi-hospital feature-icon"></i>
                    <div>
                        <span class="d-block fw-bold">Rede de Elite</span>
                        <small class="text-secondary">Einstein, Sírio-Libanês e laboratórios premium.</small>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-4 justify-content-center justify-content-lg-start list-item">
                    <i class="bi bi-cash-stack feature-icon"></i>
                    <div>
                        <span class="d-block fw-bold">Reembolso Ágil</span>
                        <small class="text-secondary">Sem burocracia para suas consultas particulares.</small>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start list-item">
                    <i class="bi bi-check2-circle feature-icon"></i>
                    <div>
                        <span class="d-block fw-bold">Troca sem Carência</span>
                        <small class="text-secondary">Aproveite seu plano atual para entrar sem espera.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 col-xl-4">
            <div class="card card-dark p-4 border-0">
                <h4 class="text-center mb-1 card-header-title">Receber Comparativo</h4>
                <p class="text-center mb-4 card-subtitle">Gratuito e direto no seu WhatsApp.</p>
                
                <form id="leadForm" action="{{ route('lead.capture') }}" method="POST">
                    @csrf
                    
                    <input type="hidden" name="utm_source" value="{{ request('utm_source') }}">
                    <input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}">
                    <input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}">
                    <input type="hidden" name="utm_content" value="{{ request('utm_content') }}">
                    <input type="hidden" name="utm_term" value="{{ request('utm_term') }}">

                    <div class="mb-3">
                        <label class="text-uppercase">Seu Nome</label>
                        <input type="text" name="name" class="form-control" placeholder="Como quer ser chamado?" required>
                    </div>

                    <div class="mb-3">
                        <label class="text-uppercase">E-mail</label>
                        <input type="email" name="email" class="form-control" placeholder="seuemail@contato.com" required>
                    </div>

                    <div class="mb-4">
                        <label class="text-uppercase">WhatsApp</label>
                        <input type="text" name="phone" id="phone" inputmode="numeric" class="form-control form-control-lg" placeholder="(11) 99999-9999" required>
                    </div>

                    <button type="submit" class="btn btn-upgrade btn-lg w-100 py-3">
                        QUERO MEU COMPARATIVO
                    </button>
                    
                    <div class="mt-3 text-center">
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="bi bi-shield-check"></i> Seus dados estão seguros e protegidos.
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInput = document.getElementById('phone');
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, "");
            if (value.length > 11) value = value.slice(0, 11);
            if (value.length > 10) value = value.replace(/^(\d{2})(\d{5})(\d{4}).*/, "($1) $2-$3");
            else if (value.length > 6) value = value.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, "($1) $2-$3");
            else if (value.length > 2) value = value.replace(/^(\d{2})(\d{0,5})/, "($1) $2");
            else if (value.length > 0) value = value.replace(/^(\d{0,2})/, "($1");
            e.target.value = value;
        });
    });
</script>

</body>
</html>