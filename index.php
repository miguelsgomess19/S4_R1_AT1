<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cálculos da Empresa</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 2rem auto; padding: 1rem; }
        .resultado { background: #f5f5f5; padding: 1rem; margin: 1rem 0; border-radius: 5px; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <h1>Dados da Empresa</h1>

    <?php
    // Definição dos dados da empresa
    $nomeEmpresa = "TechSolutions";
    $anoFundacao = 2020;
    $anoAtual = 2024;
    $funcionarios2023 = 45;
    $funcionarios2024 = 52;
    $faturamento2023 = 850000;
    $faturamento2024 = 1020000;

    // Cálculo 1: Tempo de empresa (subtração)
    $tempoEmpresa = $anoAtual - $anoFundacao;

    // Cálculo 2: Crescimento de funcionários (subtração)
    $crescimentoFuncionarios = $funcionarios2024 - $funcionarios2023;

    // Cálculo 3: Crescimento do faturamento (subtração)
    $crescimentoFaturamento = $faturamento2024 - $faturamento2023;

    // Cálculo 4: Percentual de crescimento do faturamento (divisão e multiplicação)
    $percentualCrescimento = ($crescimentoFaturamento / $faturamento2023) * 100;

    // Concatenação: montando mensagens com variáveis
    $msgTempo = "A empresa " . $nomeEmpresa . " tem " . $tempoEmpresa . " anos de existência.";
    $msgFuncionarios = "Contratamos " . $crescimentoFuncionarios . " novos funcionários em 2024.";
    $msgFaturamento = "O faturamento cresceu R$ " . number_format($crescimentoFaturamento, 2, ',', '.') . " (" . number_format($percentualCrescimento, 1, ',', '.') . "%).";

    // Comparação: verificar se o faturamento aumentou
    if ($faturamento2024 > $faturamento2023) {
        $comparacao = "O faturamento de 2024 foi MAIOR que o de 2023.";
    } else {
        $comparacao = "O faturamento de 2024 foi MENOR ou IGUAL ao de 2023.";
    }

    // Comparação: verificar se houve contratação
    if ($funcionarios2024 > $funcionarios2023) {
        $comparacaoFunc = "Houve EXPANSÃO da equipe.";
    } else {
        $comparacaoFunc = "A equipe NÃO cresceu.";
    }
    ?>

    <div class="resultado">
        <h2>Resultados</h2>
        <p><?php echo $msgTempo; ?></p>
        <p><?php echo $msgFuncionarios; ?></p>
        <p><?php echo $msgFaturamento; ?></p>
        <hr>
        <p><strong><?php echo $comparacao; ?></strong></p>
        <p><strong><?php echo $comparacaoFunc; ?></strong></p>
    </div>

    <div class="resultado">
        <h2>Resumo dos Dados</h2>
        <ul>
            <li>Empresa: <?php echo $nomeEmpresa; ?></li>
            <li>Ano de fundação: <?php echo $anoFundacao; ?></li>
            <li>Funcionários 2023: <?php echo $funcionarios2023; ?></li>
            <li>Funcionários 2024: <?php echo $funcionarios2024; ?></li>
            <li>Faturamento 2023: R$ <?php echo number_format($faturamento2023, 2, ',', '.'); ?></li>
            <li>Faturamento 2024: R$ <?php echo number_format($faturamento2024, 2, ',', '.'); ?></li>
        </ul>
    </div>
</body>
</html>