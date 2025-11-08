<?php
function sanitize($data) {
    // Adiciona uma verificação simples contra arrays para evitar erro, embora o uso de ?? [] já ajude.
    if (is_array($data)) return 'Não Informado';
    return isset($data) && trim($data) !== '' ? htmlspecialchars(trim($data)) : 'Não Informado';
}

// COLETAR DADOS PESSOAIS
$nome = sanitize($_POST['nome'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$telefone = sanitize($_POST['telefone'] ?? '');
$endereco = sanitize($_POST['endereco'] ?? '');
$nascimento = sanitize($_POST['nascimento'] ?? ''); 

// CALCULAR IDADE 
$idade = 'Não Informada';
if ($nascimento !== 'Não Informado') {
    try {
        $dataNascimento = new DateTime($nascimento);
        $hoje = new DateTime();
        $intervalo = $dataNascimento->diff($hoje);
        $idade = $intervalo->y . ' anos';

    } catch (Exception $e) {
        $idade = 'Erro no cálculo';
    }
}

// COLETAR DADOS DA EXPERIÊNCIA (Arrays)
$empresas = $_POST['empresa'] ?? []; 
$cargos = $_POST['cargo'] ?? [];
$descricoes = $_POST['descricao_exp'] ?? [];

// COLETAR DADOS DE REFERÊNCIAS (Arrays)
$ref_nomes = $_POST['ref_nome'] ?? [];
$ref_contatos = $_POST['ref_contato'] ?? [];

// INÍCIO DA GERAÇÃO DO HTML (Layout do Currículo)
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currículo Gerado: <?php echo $nome; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .cv-page { 
            max-width: 800px;
            margin: 50px auto; 
            padding: 40px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .section-title {
            color: #007bff; 
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .job-title {
            font-weight: bold;
            color: #333;
        }
        /* Estilos para impressão: Oculta a seção de ações ao imprimir */
        @media print {
            .actions-section {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="cv-page">

    <header class="text-center mb-4">
        <h1 class="display-4 text-uppercase"><?php echo $nome; ?></h1>
        
        <p class="lead mb-2">
            Nascido em: <?php echo date('d/m/Y', strtotime($nascimento)); ?> | Idade: <?php echo $idade; ?>
        </p>

        <p class="text-muted">
            <?php echo $endereco; ?> | Tel: <?php echo $telefone; ?> | Email: 
            <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
        </p>
    </header>
    
    <h2 class="section-title">Experiência Profissional</h2>
    
    <?php
    if (!empty($empresas)) {
        foreach ($empresas as $i => $empresa) {
            
            $empresa_clean = sanitize($empresa);
            $cargo_clean = sanitize($cargos[$i] ?? '');
            $descricao_clean = sanitize($descricoes[$i] ?? '');

            if ($empresa_clean === 'Não Informado' && $cargo_clean === 'Não Informado' && $descricao_clean === 'Não Informado') {
                continue; 
            }
            ?>
            
            <div class="mb-4">
                <h4 class="job-title"><?php echo $cargo_clean; ?></h4>
                <p class="text-muted mb-1"><?php echo $empresa_clean; ?></p>
                <p class="mt-2"><?php echo nl2br($descricao_clean); ?></p>
            </div>
            <hr class="text-muted my-3">
            
            <?php
        }
    } else {
        echo '<p class="text-secondary">Nenhuma experiência profissional informada.</p>';
    }
    ?>
    
    <h2 class="section-title">Referências Pessoais</h2>
    
    <?php
    if (!empty($ref_nomes)) {
        foreach ($ref_nomes as $i => $nome_ref) {
            
            $nome_ref_clean = sanitize($nome_ref);
            $contato_ref_clean = sanitize($ref_contatos[$i] ?? '');

            if ($nome_ref_clean === 'Não Informado' && $contato_ref_clean === 'Não Informado') {
                continue; 
            }
            ?>
            
            <div class="mb-3">
                <p class="mb-0">
                    <strong class="fw-bold"><?php echo $nome_ref_clean; ?></strong>
                </p>
                <p class="text-muted"><?php echo $contato_ref_clean; ?></p>
            </div>
            
            <?php
        }
    } else {
        echo '<p class="text-secondary">Nenhuma referência pessoal informada.</p>';
    }
    ?>
    
    <div class="actions-section">
        <hr class="my-5"> 

        <h2 class="section-title text-center">Ações Finais e Download 🚀</h2>
        
        <div class="row text-center">
            <div class="col-md-6 mb-3">
                <h5 class="text-primary">1. Salvar ou Imprimir</h5>
                <p class="text-secondary">Use a função nativa do navegador para salvar este currículo como PDF.</p>
                <button class="btn btn-primary btn-lg w-100" onclick="window.print()">
                    📥 Salvar como PDF / Imprimir
                </button>
            </div>
            
            <div class="col-md-6 mb-3">
                <h5 class="text-success">2. Compartilhar por E-mail</h5>
                <p class="text-secondary">Envie um e-mail com o link de acesso a este currículo.</p>
                <a 
                    href="mailto:?subject=Meu Novo Currículo Prontinho&body=Olá! Meu currículo gerado está pronto. Você pode visualizá-lo neste link: <?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                    class="btn btn-success btn-lg w-100"
                >
                    📧 Enviar Link por E-mail
                </a>
            </div>
        </div>
    </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>