<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Tarefas</title>
    
    <!-- Ícone na aba do navegador -->
    <link rel="icon" type="image/png" href="Designer.png">
    
    <!-- Link para o CSS principal -->
    <link rel="stylesheet" href="index.css">
    
    <style>
        /* Ajustes específicos para a página inicial */
        .content {
            padding-top: 0; /* Remove o padding-top padrão para colar o header no topo */
            gap: 0; /* Remove o gap entre elementos do content para controlar melhor o fluxo */
        }

        .custom-header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 3rem;
            background-color: var(--bg-card, #1e293b);
            border-bottom: 1px solid #334155;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-logo img {
            height: 50px;
            width: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #3b82f6; /* Borda azul para destacar a logo */
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
        }

        .header-logo h1 {
            font-size: 1.5rem;
            color: #ffffff;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-btn {
            background-color: #3b82f6;
            color: white;
            padding: 10px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 900;
            transition: all 0.3s ease;
            display: inline-block;
            border: 1px solid transparent;
        }

        .login-btn:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 4rem 2rem;
            width: 100%;
        }

        .hero-banner {
            max-width: 800px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
        }

        .hero-banner h2 {
            font-size: 2.5rem;
            color: #ffffff;
        }

        .hero-banner p {
            font-size: 1.1rem;
            color: #8f9db3;
            line-height: 1.6;
            font-weight: 400; /* Define um peso mais leve que o global que é 900 */
            max-width: 600px;
        }

        .hero-image {
            max-width: 100%;
            height: auto;
            max-height: 400px;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
            border: 1px solid #334155;
            margin-top: 1rem;
            opacity: 0.9;
            transition: opacity 0.3s, transform 0.3s;
        }

        .hero-image:hover {
            opacity: 1;
            transform: scale(1.02);
        }

        @media (max-width: 768px) {
            .custom-header {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }
            .hero-banner h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="content">
        <!-- Header com a logo e botão de login -->
        <header class="custom-header">
            <div class="header-logo">
                <img src="Designer.png" alt="Logo">
                <h1>TaskFlow Manager</h1>
            </div>
            
            <a href="login.php" class="login-btn">Fazer Login</a>
        </header>

        <!-- Seção principal da página inicial -->
        <main class="main-container">
            <div class="hero-banner">
                <h2>Gerencie suas tarefas com excelência</h2>
                <p>Organize, priorize e finalize seus projetos com facilidade. Acesse o sistema e mantenha sua equipe alinhada e no caminho certo.</p>
                <img src="Designer.png" alt="Ilustração do Sistema" class="hero-image">
            </div>
        </main>
    </div>
</body>
</html>
