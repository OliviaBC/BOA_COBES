<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redefinição de Senha - Portal Consignado</title>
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
        .btn {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Portal Consignado - SEGES</h1>
        <p>Redefinição de Senha</p>
    </div>

    <div class="content">
        <p>Olá <strong>{{ $consignataria->razao_social }}</strong>,</p>

        <p>Recebemos uma solicitação para redefinir a senha da sua conta no Portal Consignado.</p>

        <div class="info-box">
            <h3>Informações da Conta:</h3>
            <p><strong>CNPJ:</strong> {{ $consignataria->cnpj_formatado }}</p>
            <p><strong>E-mail:</strong> {{ $consignataria->email }}</p>
            <p><strong>Data da Solicitação:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <p>Para redefinir sua senha, clique no botão abaixo:</p>

        <div style="text-align: center;">
            <a href="{{ url('/reset-password/' . $token) }}" class="btn">
                Redefinir Minha Senha
            </a>
        </div>

        <p><strong>Importante:</strong> Este link é válido por <strong>24 horas</strong> por questões de segurança.</p>

        <div class="warning">
            <h4>⚠️ Avisos de Segurança:</h4>
            <ul>
                <li>Não compartilhe este link com outras pessoas</li>
                <li>Use apenas em dispositivos confiáveis</li>
                <li>Se você não solicitou esta redefinição, ignore este e-mail</li>
                <li>Após redefinir, faça logout em todos os dispositivos</li>
            </ul>
        </div>

        <p>Se o botão não funcionar, copie e cole o link abaixo no seu navegador:</p>
        <p style="word-break: break-all; background: #f1f5f9; padding: 10px; border-radius: 4px; font-size: 14px;">
            {{ url('/reset-password/' . $token) }}
        </p>

        <p>Se você não solicitou esta redefinição de senha, pode ignorar este e-mail com segurança. Sua senha atual permanecerá inalterada.</p>

        <p>Em caso de dúvidas, entre em contato conosco através do <a href="{{ route('fale-conosco') }}">formulário de contato</a>.</p>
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
