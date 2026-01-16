<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Mensagem de Contato - Portal Consignado</title>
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
            background: #dc2626;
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
        .message-box {
            background: #fef3c7;
            border: 1px solid #f59e0b;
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
            background: #dc2626;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 5px;
        }
        .urgent {
            background: #fee2e2;
            border: 1px solid #ef4444;
            color: #991b1b;
            padding: 10px;
            border-radius: 6px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Portal Consignado - SEGES</h1>
        <p>Nova Mensagem de Contato</p>
    </div>

    <div class="content">
        <div class="urgent">
            <strong>⚠️ ATENÇÃO:</strong> Nova mensagem recebida através do formulário de contato.
        </div>

        <div class="info-box">
            <h3>Informações do Contato:</h3>
            <p><strong>Nome:</strong> {{ $contato->nome }}</p>
            <p><strong>E-mail:</strong> {{ $contato->email }}</p>
            <p><strong>Telefone:</strong> {{ $contato->telefone ?: 'Não informado' }}</p>
            <p><strong>Assunto:</strong> {{ $contato->assunto_texto }}</p>
            <p><strong>Data/Hora:</strong> {{ $contato->created_at->format('d/m/Y H:i:s') }}</p>
            <p><strong>Protocolo:</strong> #{{ str_pad($contato->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p><strong>IP:</strong> {{ $contato->ip_address }}</p>
            @if($contato->consignataria_id)
                <p><strong>Consignatária:</strong> ID {{ $contato->consignataria_id }} (Usuário logado)</p>
            @else
                <p><strong>Usuário:</strong> Não logado</p>
            @endif
        </div>

        <div class="message-box">
            <h3>Mensagem:</h3>
            <p style="white-space: pre-wrap;">{{ $contato->mensagem }}</p>
        </div>

        <p><strong>Ações Recomendadas:</strong></p>
        <ul>
            <li>Analisar a mensagem e classificar por prioridade</li>
            <li>Responder ao usuário em até 24 horas úteis</li>
            <li>Marcar como respondido no sistema após o contato</li>
            <li>Arquivar após a resolução</li>
        </ul>

        <div style="text-align: center; margin: 30px 0;">
            <a href="mailto:{{ $contato->email }}?subject=Re: {{ $contato->assunto_texto }} - Protocolo #{{ str_pad($contato->id, 6, '0', STR_PAD_LEFT) }}" class="btn">
                Responder por E-mail
            </a>
        </div>

        <p><strong>Observações:</strong></p>
        <ul>
            <li>Este e-mail foi enviado automaticamente pelo sistema</li>
            <li>Mantenha o número de protocolo em todas as comunicações</li>
            <li>Para dúvidas sobre o sistema, consulte a documentação interna</li>
        </ul>
    </div>

    <div class="footer">
        <p><strong>Secretaria Municipal de Gestão - SEGES</strong></p>
        <p>Prefeitura de São Paulo</p>
        <p>Portal Consignado - Sistema de Contatos</p>
        <p style="margin-top: 20px; font-size: 12px;">
            Este é um e-mail automático do sistema. Não responda a esta mensagem.
        </p>
    </div>
</body>
</html>
