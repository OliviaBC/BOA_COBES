<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Contato - Portal BOA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #1e40af;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background: #f8fafc;
            padding: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 0 0 8px 8px;
        }
        .info-box {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Portal BOA - SEGES</h1>
        <p>Recebemos sua mensagem!</p>
    </div>

    <div class="content">
        <p>Olá <strong>{{ $contato->nome }}</strong>,</p>

        <p>Recebemos sua mensagem através do formulário de contato do Portal BOA. Agradecemos por entrar em contato conosco!</p>

        <div class="info-box">
            <h3>Detalhes da sua mensagem:</h3>
            <p><strong>Assunto:</strong> {{ $contato->assunto_texto }}</p>
            <p><strong>Data:</strong> {{ $contato->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Protocolo:</strong> #{{ str_pad($contato->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>

        <p>Nossa equipe irá analisar sua solicitação e entrará em contato em até <strong>24 horas úteis</strong>.</p>

        <p>Enquanto isso, você pode:</p>
        <ul>
            <li>Consultar nossa <a href="{{ route('faq') }}">seção de Dúvidas Frequentes</a></li>
            <li>Verificar a <a href="{{ route('legislacao') }}">legislação aplicável</a></li>
            <li>Acessar informações <a href="{{ route('institucional') }}">sobre a SEGES</a></li>
        </ul>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('faq') }}" class="btn">Ver FAQ</a>
            <a href="{{ route('institucional') }}" class="btn">Sobre a SEGES</a>
        </div>

        <p><strong>Importante:</strong> Guarde este e-mail como comprovante do seu contato. O número de protocolo pode ser solicitado para acompanhamento.</p>
    </div>

    <div class="footer">
        <p><strong>Secretaria Municipal de Gestão - SEGES</strong></p>
        <p>Prefeitura de São Paulo</p>
        <p>Telefone: (11) 3113-8000 | E-mail: suporte@seges.prefeitura.sp.gov.br</p>
        <p>Rua São Bento, 405 - Centro, São Paulo - SP, 01011-100</p>
        <p style="margin-top: 20px; font-size: 12px;">
            Este é um e-mail automático. Por favor, não responda a esta mensagem.
        </p>
    </div>
</body>
</html>
