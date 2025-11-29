<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toque de Encanto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../CSS/home.css">
    <link rel="stylesheet" href="../CSS/menu.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../JS/menu.js"></script>
    
</head>
<body>
    <header>
        <nav id="navbar">
            <i class="">#Toque de Encanto</i>
            <ul id="nav_list">
                <li class="nav-item">
                    <a href="#" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link">Cardápio</a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link">Avaliações</a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link">Avaliações</a>
                </li>
               <a href="cadastro.php">
                <button class="btn-default">
                    Peça Aqui
                </button>
                </a>
            </ul>
        </nav> 
        <button class="mobile-btn">
            <i class="fa-solid fa-bars"></i>
        </button> 
        <div class="mobile-menu">
            <ul class="mobile-nav-list">
                <li class="nav-item"><a href="#home">Home</a></li>
                <li class="nav-item"><a href="#cardapio">Cardápio</a></li>
                <li class="nav-item"><a href="#depoimentos">Avaliações</a></li>
            </ul>
        </div>      
    </header>

    <main class="content">
        <section class="home" id="home">
            <div class="cta">
                <h1 class="title">
                    Adoçando a vida das pessoas desde  <span>2021</span>
                </h1>
                <p class="descricao">
                    "Hoje é dia de se permitir um carinho em forma de sobremesa!
                </p>
                <div class="cta-buttons">
                    <a href="" class="btn-default">Ver Cardápio</a>
                    <a href="" class="phone-button">
                        <button class="btn-default">
                            <i class="fa-solid fa-phone"></i>
                        </button>
                        (67) 99306-0235
                    </a>
                </div>

            </div>
            <div class="banner">
                <img src="../imagem/logo.jpeg" alt="Imagem Principal da Loja">
            </div>
        </section>
    </main>
    <section class="cardapio" id="cardapio">
        <h2 class="section-title">Cardápio</h2>
        <h3 class="section-subtitle">Nossas Doçuras</h3>
        <div class="area-cards">
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/bolo prestigio.jpeg" alt="Imagem do bolo" class="card-imagem">
                <h3 class="card-title">Bolo de Prestigio</h3>
                <span class="card-descricao">
                   Bolo Prestígio (massa de chocolate 50% cacau com recheio de coco cremoso e brigadeiro 50% cacau)
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$150,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/bombom de uva.jpeg" alt="Imagem do Lanche" class="card-imagem">
                <h3 class="card-title">Bombom de Uva</h3>
                <span class="card-descricao">
                    Bombom de uva (creme de ninho trufado com uvas verdes sem caroço e cobertura de ganache de chocolate blend).
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$90,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/Chocottone.jpeg" alt="Imagem do chocotone" class="card-imagem">
                <h3 class="card-title">Chocottone</h3>
                <span class="card-descricao">
                    CHOCOTTONE trufado com massa artesanal e recheio de brigadeiro de chocolate 50% cacau.
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$70,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/doce de ninho.jpeg" alt="Imagem do Lanche" class="card-imagem">
                <h3 class="card-title">Ninho Temático</h3>
                <span class="card-descricao">
                    100 unidades de docinhos de leite ninho personalizados com o tema branca de neve.
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$140,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/docinho de coco.jpeg" alt="Imagem do Lanche" class="card-imagem">
                <h3 class="card-title">Docinho de coco</h3>
                <span class="card-descricao">
                    50 unidades de docinhos de coco e 50 unidades de docinhos de chocolate 50% cacau.
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$140,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/manjar.jpeg" alt="Imagem do Lanche" class="card-imagem">
                <h3 class="card-title">Manjar de coco</h3>
                <span class="card-descricao">
                    Manjar de coco cremoso com calda de ameixas.
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$70,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/ninho nutela.jpeg" alt="Imagem do Lanche" class="card-imagem">
                <h3 class="card-title">Docinhos com Nutela</h3>
                <span class="card-descricao">
                    100 unidades de docinhos de leite ninho com decoração de Nutella.
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$170,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-heart">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <img src="../imagem/pudim.jpeg" alt="Imagem do Lanche" class="card-imagem">
                <h3 class="card-title">Pudim de Leite Condensado</h3>
                <span class="card-descricao">
                    Pudim de leite condensado com calda de açúcar caramelizado.
                </span>
                <div class="card-rate">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i>
                    <span>(500+)</span>
                </div>
                <div class="card-price">
                    <h4>R$40,00</h4>
                    <button class="btn-default">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
    <section class="depoimentos" id="depoimentos">
        <img src="../imagem/pngwing.com (6) (1).png" alt="Imagem de uma chefe de cozinha" class="imagem-chef">
        <div class="depoimentos-content">
            <h2 class="section-title">
                Depoimentos
            </h2>
            <h3 class="section-subtitle">
                O que os clientes falam sobre nós.
            </h3>
            <div class="area-feedbacks">
                <div class="feedbacks">
                    <img src="../imagem/pngwing.com (9) (1).png" alt="" class="imagem-avatar">
                    <div class="feedback-content">
                        <p>
                            Leticia Souza
                            <span>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </p>
                        <p>
                            O pudim de doce leite condensado é o melhpr doce da vida.
                        </p>
                    </div>
                </div>
                <div class="feedbacks">
                    <img src="../imagem/pngwing.com (8) (1).png" alt="" class="imagem-avatar">
                    <div class="feedback-content">
                        <p>
                            Lucas Oliveira
                            <span>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                        </p>
                        <p>
                            Toque de encanto é a melhor de Campo Grande.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="footer-itens">
            <span class="copyright">
                &copy 2025 Toque de Encanto
            </span>
            <div class="social-media-buttons">
                <a href=""><i class="fa-brands fa-whatsapp"></i></a>
                <a href="https://www.instagram.com/enildadarosa/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.linkedin.com/in/enildacaceres/" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
            </div>
        </div>
    </footer>

</body>
</html>