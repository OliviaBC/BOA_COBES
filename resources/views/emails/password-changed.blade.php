<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senha Alterada - Portal BOA</title>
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
            background: #10b981;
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
        .success-box {
            background: #d1fae5;
            border: 1px solid #10b981;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .warning {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 8px;
            padding: 15px;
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
        .info-box {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Portal BOA - SEGES</h1>
        <p>Senha Alterada com Sucesso</p>
    </div>

    <div class="content">
        <p>Olá <strong>{{ $users->nome }}</strong>,</p>

        <div class="success-box">
            <h3>✅ Senha Alterada com Sucesso!</h3>
            <p>Sua senha foi redefinida com sucesso em <strong>{{ now()->format('d/m/Y H:i') }}</strong>.</p>
        </div>

        <div class="info-box">
            <h3>Informações da Conta:</h3>
            <p><strong>CNPJ:</strong> {{ $consignataria->cnpj_formatado }}</p>
            <p><strong>E-mail:</strong> {{ $consignataria->email }}</p>
            <p><strong>Data da Alteração:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <p>Agora você pode fazer login no Portal BOA com sua nova senha.</p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('login') }}" class="btn">
                Acessar o Portal
            </a>
        </div>

        <div class="warning">
            <h4>🔒 Medidas de Segurança Recomendadas:</h4>
            <ul>
                <li><strong>Faça logout em todos os dispositivos</strong> onde estava logado anteriormente</li>
                <li>Use uma senha forte e única</li>
                <li>Não compartilhe sua senha com outras pessoas</li>
                <li>Ative a verificação em duas etapas se disponível</li>
                <li>Monitore suas atividades de login regularmente</li>
            </ul>
        </div>

        <p><strong>Importante:</strong> Se você não solicitou esta alteração de senha, entre em contato conosco imediatamente através do <a href="{{ route('fale-conosco') }}">formulário de contato</a>.</p>

        <p>Para sua segurança, recomendamos que você:</p>
        <ul>
            <li>Altere sua senha regularmente</li>
            <li>Use senhas diferentes para cada serviço</li>
            <li>Mantenha seus dados de contato atualizados</li>
            <li>Reporte qualquer atividade suspeita</li>
        </ul>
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
