<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MercaFlow | Estoque e vendas para pequenos mercados</title>
    <style>
        :root {
            --brand: #146c43;
            --brand-dark: #0d4d30;
            --accent: #f4b740;
            --ink: #173027;
            --muted: #5d6d66;
            --line: #dce8e2;
            --bg: #fcfffd;
            --card: #ffffff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background:
                radial-gradient(circle at top right, rgba(20, 108, 67, 0.12), transparent 20%),
                linear-gradient(180deg, #fdfefc, #f6fbf8);
            color: var(--ink);
        }

        a { color: inherit; text-decoration: none; }

        .hero {
            padding: 72px 24px 48px;
        }

        .container {
            width: min(1120px, 100%);
            margin: 0 auto;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 28px;
            align-items: center;
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(20, 108, 67, 0.1);
            color: var(--brand);
            font: 700 0.75rem/1 "Segoe UI", sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        h1 {
            margin: 18px 0 18px;
            font-size: clamp(2.4rem, 5vw, 4.6rem);
            line-height: 0.98;
        }

        .lead {
            font: 400 1.15rem/1.7 "Segoe UI", sans-serif;
            color: var(--muted);
            max-width: 640px;
        }

        .cta-row {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .button {
            padding: 14px 20px;
            border-radius: 14px;
            font: 700 0.95rem/1 "Segoe UI", sans-serif;
        }

        .button.primary {
            background: var(--brand);
            color: #fff;
        }

        .button.secondary {
            border: 1px solid var(--line);
            background: #fff;
        }

        .hero-card, .feature, .pricing-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 26px;
            box-shadow: 0 18px 40px rgba(16, 56, 38, 0.08);
        }

        .hero-card {
            padding: 28px;
            background: linear-gradient(180deg, #134d33, #146c43);
            color: #fff;
        }

        .hero-card h2 {
            margin-top: 0;
            font-size: 1.8rem;
        }

        .hero-card p,
        .hero-card li {
            font-family: "Segoe UI", sans-serif;
            color: rgba(255,255,255,0.88);
        }

        .hero-card ul {
            margin: 18px 0 0;
            padding-left: 18px;
        }

        .section {
            padding: 18px 24px 64px;
        }

        .section h2 {
            font-size: 2rem;
            margin-bottom: 18px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .feature, .pricing-card {
            padding: 24px;
        }

        .feature h3, .pricing-card h3 {
            margin-top: 0;
            margin-bottom: 12px;
        }

        .feature p, .pricing-card p, .pricing-card li {
            font: 400 1rem/1.7 "Segoe UI", sans-serif;
            color: var(--muted);
        }

        .pricing {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .price {
            font-size: 2rem;
            color: var(--brand);
        }

        .contact-box {
            margin-top: 24px;
            padding: 24px;
            border-radius: 26px;
            background: linear-gradient(135deg, #fff8e6, #ffffff);
            border: 1px solid #f0dfb1;
            font-family: "Segoe UI", sans-serif;
        }

        @media (max-width: 900px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Sistema comercial</span>
                <h1>MercaFlow</h1>
                <p class="lead">Estoque e vendas na velocidade do seu mercado. Um sistema criado para mercadinhos, padarias, conveniencias e pequenos supermercados que precisam vender rapido e controlar melhor o negocio.</p>
                <div class="cta-row">
                    <a class="button primary" href="https://wa.me/5500000000000?text=Tenho%20interesse%20no%20MercaFlow">Falar no WhatsApp</a>
                    <a class="button secondary" href="/login">Ver sistema</a>
                </div>
            </div>

            <aside class="hero-card">
                <h2>O que o MercaFlow faz</h2>
                <ul>
                    <li>Controla estoque de forma simples</li>
                    <li>Registra vendas com rapidez no caixa</li>
                    <li>Permite leitura por codigo de barras</li>
                    <li>Mostra produtos com estoque baixo</li>
                    <li>Entrega relatorios de venda e movimentacao</li>
                </ul>
            </aside>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <h2>Beneficios para o dia a dia</h2>
            <div class="features">
                <article class="feature">
                    <h3>Venda com controle</h3>
                    <p>Evite vender acima do estoque e acompanhe as saidas de forma segura.</p>
                </article>
                <article class="feature">
                    <h3>Reposicao inteligente</h3>
                    <p>Veja rapidamente quais produtos estao abaixo do minimo e precisam ser repostos.</p>
                </article>
                <article class="feature">
                    <h3>Caixa mais agil</h3>
                    <p>Use leitor de codigo de barras para acelerar o atendimento e reduzir erro manual.</p>
                </article>
                <article class="feature">
                    <h3>Relatorios simples</h3>
                    <p>Descubra o que vende mais, como anda o faturamento e onde estao os gargalos.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2>Planos sugeridos para venda</h2>
            <div class="pricing">
                <article class="pricing-card">
                    <h3>Implantacao unica</h3>
                    <div class="price">R$ 1.500</div>
                    <p>Ideal para fechar os primeiros clientes com entrada mais direta.</p>
                </article>
                <article class="pricing-card">
                    <h3>Entrada + mensalidade</h3>
                    <div class="price">R$ 800 + R$ 199/m</div>
                    <p>Modelo mais equilibrado para gerar receita recorrente.</p>
                </article>
                <article class="pricing-card">
                    <h3>Licenca + suporte</h3>
                    <div class="price">R$ 2.500</div>
                    <p>Boa opcao para clientes que preferem comprar e pagar manutencao separada.</p>
                </article>
            </div>

            <div class="contact-box">
                <strong>Pronto para demonstrar</strong>
                <p>Use esta pagina para captar clientes, envie o texto comercial por WhatsApp e apresente o sistema ao vivo.</p>
                <p>Arquivos de apoio: `docs/branding.md`, `docs/whatsapp-vendas.md` e `docs/proposta-comercial.md`.</p>
            </div>
        </div>
    </section>
</body>
</html>
