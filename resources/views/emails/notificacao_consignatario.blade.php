<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificação - Portal Consignado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #8b5cf6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #8b5cf6;
            margin: 0;
            font-size: 24px;
        }
        .content {
            margin-bottom: 30px;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #8b5cf6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box h3 {
            margin: 0 0 10px 0;
            color: #8b5cf6;
            font-size: 16px;
        }
        .info-item {
            margin: 8px 0;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .message {
            background-color: #e8f4fd;
            border: 1px solid #bee5eb;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background-color: #8b5cf6;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 0;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Portal Consignado</h1>
            <p>Notificação de Atualização de Solicitação</p>
        </div>

        <div class="content">
            <p>Prezado(a) <strong>{{ $consignataria->razao_social }}</strong>,</p>

            <p>Informamos que sua solicitação foi atualizada e requer atenção.</p>

            <div class="info-box">
                <h3>📋 Detalhes da Solicitação</h3>
                <div class="info-item">
                    <span class="info-label">Número do Protocolo:</span>
                    <span class="info-value">{{ $solicitacao->numero_protocolo }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tipo de Consignatário:</span>
                    <span class="info-value">{{ $solicitacao->tipo_consignatario_nome }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status Atual:</span>
                    <span class="info-value">{{ $solicitacao->status->getNome() }}</span>
                </div>
            </div>

            @if($prazo_documentacao)
            <div class="warning">
                <h3>⚠️ Prazo Importante</h3>
                <p><strong>Prazo para Documentação:</strong> {{ \Carbon\Carbon::parse($prazo_documentacao)->format('d/m/Y H:i') }}</p>
                <p>Certifique-se de enviar todos os documentos obrigatórios dentro deste prazo.</p>
            </div>
            @endif

            @if($processo_sei)
            <div class="info-box">
                <h3>📄 Informações do Processo SEI</h3>
                <div class="info-item">
                    <span class="info-label">Número do Processo:</span>
                    <span class="info-value">{{ $processo_sei }}</span>
                </div>
            </div>
            @endif

            @if($mensagem)
            <div class="message">
                <h3>💬 Mensagem do Administrador</h3>
                <p>{{ $mensagem }}</p>
            </div>
            @endif

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('solicitacoes.show', $solicitacao) }}" class="button">
                    Acessar Solicitação
                </a>
            </div>

            <p>Para acompanhar o status de sua solicitação e enviar documentos, acesse o portal através do botão acima.</p>

            <p>Em caso de dúvidas, entre em contato conosco através dos canais de atendimento disponíveis no portal.</p>
        </div>

        <div class="footer">
            <p>Esta é uma mensagem automática do Portal Consignado.</p>
            <p>Não responda a este e-mail. Para suporte, utilize os canais oficiais do portal.</p>
        </div>
    </div>
</body>
</html>
