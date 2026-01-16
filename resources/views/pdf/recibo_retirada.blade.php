<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Recibo de Retirada de Bem</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; }
        .section { margin-bottom: 20px; }
        .footer { margin-top: 50px; text-align: center; }
        .assinatura { margin-top: 40px; border-top: 1px solid #000; display: inline-block; width: 300px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>RECIBO DE INTERESSE E RETIRADA DE BEM</h2>
        <p>Prefeitura Municipal - Sistema de Gestão de Bens</p>
    </div>

    <div class="section">
        <p><strong>DADOS DO INTERESSADO:</strong></p>
        <p>Nome: {{ $interesse->user->name }}<br>
           RF: {{ $interesse->user->rf }}<br>
           Secretaria/Unidade: {{ $interesse->user->secretaria }} / {{ $interesse->user->unidade }}</p>
    </div>

    <div class="section">
        <p><strong>DADOS DO BEM:</strong></p>
        <p>Item: {{ $interesse->oferta->nome_do_produto }}<br>
           Quantidade Solicitada: {{ $interesse->qtde_desejada }}<br>
           Data da Solicitação: {{ $interesse->confirmed_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <p>O presente documento comprova o interesse no bem acima citado, permitindo que o interessado proceda com a baixa no sistema SEI conforme normas vigentes.</p>
    </div>

    <div class="footer">
        <p>{{ now()->format('d/m/Y') }}</p>
        <div class="assinatura">
            Assinatura do Responsável
        </div>
    </div>
</body>
</html>