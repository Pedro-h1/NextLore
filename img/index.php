<?php
/*
 * =============================================
 * ARQUIVO: index.php
 * FUNÇÃO: Menu principal do sistema
 * =============================================
 *
 * Primeira página após o login.
 * valida_sessao.php garante que apenas usuários
 * logados chegam até aqui.
 */
include('valida_sessao.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore o universo dos games no NextLore.">
    <title>NextLore</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-jogos">
    <header class="top-header">
        <!-- Logotipo do NextLore; leva o usuário de volta ao menu principal. -->
        <a href="index.php" class="brand-logo" aria-label="NextLore - início">
            <img src="img/Logotipo.webp" alt="NextLore">
        </a>
        <nav class="menu" aria-label="Navegação principal">
            <ul>
                <li><a href="#lancamentos">LANÇAMENTOS RECENTES</a></li>
                <li><a href="#titulo-classificacoes">CLASSIFICAÇÕES</a></li>
            </ul>
        </nav>
        <a href="instalar.php" class="btn-terciary">Cadastrar</a>
        <a href="biblioteca.php" class="btn-fourth">Meus Jogos</a>
        <a href="logout.php" class="btn-terciary">Sair</a>
    </header>

    <main class="conteudo-menu">
        <!-- Nesta etapa, "Admin" é um nome de demonstração. Na integração com PHP,
             ele poderá ser substituído pelo nome do usuário autenticado. -->
        <div class="welcome-user" aria-label="Boas-vindas">
            <p>Bem-vindo, <strong class="nome-usuario"><?php echo  htmlspecialchars($_SESSION['usuario']); ?></strong>
        </div>

        <section id="lancamentos" aria-labelledby="titulo-lancamentos">
            <h2 id="titulo-lancamentos">LANÇAMENTOS RECENTES</h2>
            <div class="carrossel">

                <article class="card-jogo card-com-fundo">
                    <img class="imagem-fundo" src="img/fundos/gta-vi.jpg" alt="" aria-hidden="true">
                    <img class="capa-jogo" src="img/gta.jpg" alt="Capa de Grand Theft Auto VI">
                    <div class="informacoes">
                        <h3>Grand Theft Auto VI</h3>
                        <p>Jason e Lucia vivem uma jornada de crimes e aventuras em Vice City.</p>
                    </div>
                </article>
                <article class="card-jogo card-com-fundo">
                    <img class="imagem-fundo" src="img/fundos/assassins-creed-black-flag.avif" alt="" aria-hidden="true">
                    <img class="capa-jogo" src="img/assasins.jpg" alt="Capa de Assassin&#x27;s Creed Black Flag Resynced">
                    <div class="informacoes">
                        <h3>Assassin&#x27;s Creed Black Flag Resynced</h3>
                        <p>Viva como Edward Kenway, um pirata em busca de riquezas e aventuras no Caribe.</p>
                    </div>
                </article>
                <article class="card-jogo card-com-fundo">
                    <img class="imagem-fundo" src="img/fundos/civilization-vii.jpg" alt="" aria-hidden="true">
                    <img class="capa-jogo" src="img/civilization.jpg" alt="Capa de Civilization VII">
                    <div class="informacoes">
                        <h3>Civilization VII</h3>
                        <p>Construa um império e conduza sua civilização por diferentes eras.</p>
                    </div>
                </article>
                <article class="card-jogo card-com-fundo">
                    <img class="imagem-fundo" src="img/fundos/battlefield-redsec.jpg" alt="" aria-hidden="true">
                    <img class="capa-jogo" src="img/battlefield.jpg" alt="Capa de Battlefield REDSEC">
                    <div class="informacoes">
                        <h3>Battlefield REDSEC</h3>
                        <p>Participe de batalhas de grande escala e lute pela sobrevivência.</p>
                    </div>
                </article>
            </div>
        </section>

        <section id="classificacoes" aria-labelledby="titulo-classificacoes">
            <h2 id="titulo-classificacoes" class="titulo-classificacoes">CLASSIFICAÇÕES</h2>

            <section class="categoria" aria-label="Ação">
                <h2>AÇÃO</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/gta-vi.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/gta.jpg" alt="Capa de Grand Theft Auto VI">
                        <div class="informacoes">
                            <h3>Grand Theft Auto VI</h3>
                            <p>Jason e Lucia vivem uma jornada de crimes e aventuras em Vice City.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/far-cry-5.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/farcry.jpg" alt="Imagem de Far Cry">
                        <div class="informacoes">
                            <h3>Far Cry 6</h3>
                            <p>Lute contra uma ditadura e participe de uma revolução na ilha de Yara.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/the-last-of-us-2.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/tlou.jpg" alt="Capa de The Last of Us Part II Remastered">
                        <div class="informacoes">
                            <h3>The Last of Us Part II Remastered</h3>
                            <p>Ellie busca vingança em um mundo devastado por uma infecção.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Aventura">
                <h2>AVENTURA</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/assassins-creed-black-flag.avif" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/assasins.jpg" alt="Capa de Assassin&#x27;s Creed Black Flag Resynced">
                        <div class="informacoes">
                            <h3>Assassin&#x27;s Creed Black Flag Resynced</h3>
                            <p>Viva como Edward Kenway, um pirata em busca de riquezas e aventuras no Caribe.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/god-of-war-ragnarok.png" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/gow.jpg" alt="Capa de God of War Ragnarök">
                        <div class="informacoes">
                            <h3>God of War Ragnarök</h3>
                            <p>Kratos e Atreus enfrentam deuses e criaturas da mitologia nórdica.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/red-dead-redemption-2.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/reddead.png" alt="Capa de Red Dead Redemption 2">
                        <div class="informacoes">
                            <h3>Red Dead Redemption 2</h3>
                            <p>Acompanhe Arthur Morgan em uma história de sobrevivência no Velho Oeste.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Rpg">
                <h2>RPG</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/elden-ring.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/eldering.jpg" alt="Capa de Elden Ring">
                        <div class="informacoes">
                            <h3>Elden Ring</h3>
                            <p>Explore um mundo fantástico cheio de criaturas, mistérios e grandes desafios.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/clair-obscur-expedition-33.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/expedition.jpg" alt="Capa de Clair Obscur: Expedition 33">
                        <div class="informacoes">
                            <h3>Clair Obscur: Expedition 33</h3>
                            <p>Uma expedição tenta derrotar uma misteriosa Artífice que ameaça a humanidade.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/the-witcher-3.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/thewitcher.png" alt="Capa de The Witcher 3: Wild Hunt">
                        <div class="informacoes">
                            <h3>The Witcher 3: Wild Hunt</h3>
                            <p>Geralt de Rívia procura sua filha adotiva enquanto enfrenta monstros e perigos.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Estratégia">
                <h2>ESTRATÉGIA</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/age-of-empires.png" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/ageofempires.jpg" alt="Capa de Age of Empires II: Definitive Edition">
                        <div class="informacoes">
                            <h3>Age of Empires II: Definitive Edition</h3>
                            <p>Desenvolva uma civilização e construa um império ao longo da história.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/civilization-vii.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/civilization.jpg" alt="Capa de Civilization VII">
                        <div class="informacoes">
                            <h3>Civilization VII</h3>
                            <p>Construa civilizações e conduza seu império por diferentes eras em partidas por turnos.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/starcraft-ii.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/starcraft.jpg" alt="Capa de StarCraft II">
                        <div class="informacoes">
                            <h3>StarCraft II</h3>
                            <p>Comande uma das três raças em batalhas estratégicas pelo controle da galáxia.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Fps">
                <h2>FPS</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/valorant.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/valorant.png" alt="Capa de Valorant">
                        <div class="informacoes">
                            <h3>Valorant</h3>
                            <p>Escolha agentes com habilidades especiais e enfrente equipes em batalhas táticas.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/counter-strike-2.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/counterstrike2.jpg" alt="Capa de Counter-Strike 2">
                        <div class="informacoes">
                            <h3>Counter-Strike 2</h3>
                            <p>Participe de confrontos competitivos que exigem precisão e trabalho em equipe.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/war-dogs.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/wardogs.jpg" alt="Capa de WARDOGS">
                        <div class="informacoes">
                            <h3>WARDOGS</h3>
                            <p>Enfrente outros jogadores em combates militares multiplayer.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Battle Royale">
                <h2>BATTLE ROYALE</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/call-of-duty-warzone.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/callofduty.png" alt="Capa de Call of Duty: Warzone">
                        <div class="informacoes">
                            <h3>Call of Duty: Warzone</h3>
                            <p>Entre em um campo de batalha de grande escala e lute pela sobrevivência.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/fortnite.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/fortnite.jpg" alt="Capa de Fortnite">
                        <div class="informacoes">
                            <h3>Fortnite</h3>
                            <p>Enfrente jogadores em uma ilha utilizando armas, estratégias e construções.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/battlefield-redsec.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/battlefield.jpg" alt="Capa de Battlefield REDSEC">
                        <div class="informacoes">
                            <h3>Battlefield REDSEC</h3>
                            <p>Sobreviva em confrontos de grande escala onde apenas os melhores avançam.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Moba">
                <h2>MOBA</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/league-of-legends.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/lol.jpg" alt="Capa de League of Legends">
                        <div class="informacoes">
                            <h3>League of Legends (LoL)</h3>
                            <p>Escolha seu campeão, domine a arena e lute pela glória em equipe.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/dota-2.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/dota2.jpg" alt="Capa de Dota 2">
                        <div class="informacoes">
                            <h3>Dota 2</h3>
                            <p>Use estratégia e trabalhe em equipe em batalhas épicas cinco contra cinco.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/deadlock.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/deadlock.jpg" alt="Capa de Deadlock">
                        <div class="informacoes">
                            <h3>Deadlock</h3>
                            <p>Combine habilidades especiais e combates de tiro em partidas por equipes.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Simulação">
                <h2>SIMULAÇÃO</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/the-sims-4.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/thesims.png" alt="Capa de The Sims 4">
                        <div class="informacoes">
                            <h3>The Sims 4</h3>
                            <p>Crie personagens, construa casas incríveis e viva uma vida sem limites.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/microsoft-flight-simulator-2024.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/thefightsimulator.jpg" alt="Capa de Microsoft Flight Simulator 2024">
                        <div class="informacoes">
                            <h3>Microsoft Flight Simulator 2024</h3>
                            <p>Assuma o manche, explore o planeta real e conquiste os céus.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/inZOI.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/inzoi.png" alt="Capa de inZOI">
                        <div class="informacoes">
                            <h3>inZOI</h3>
                            <p>Crie personagens e acompanhe suas vidas em uma cidade virtual.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="categoria" aria-label="Puzzle">
                <h2>PUZZLE</h2>
                <div class="carrossel">

                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/portal-2.webp" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/portal2.jpg" alt="Capa de Portal 2">
                        <div class="informacoes">
                            <h3>Portal 2</h3>
                            <p>Desafie a física, abra portais e resolva enigmas em câmaras de teste.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/tetris.avif" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/tetris.jpg" alt="Capa de Tetris">
                        <div class="informacoes">
                            <h3>Tetris</h3>
                            <p>Encaixe as peças, acelere sua mente e bata seus recordes neste clássico eterno.</p>
                        </div>
                    </article>
                    <article class="card-destaque card-com-fundo">
                        <img class="imagem-fundo" src="img/fundos/order-of-the-sinking-star.jpg" alt="" aria-hidden="true">
                        <img class="capa-jogo" src="img/orderofthesinkingstar.png" alt="Capa de Order of the Sinking Star">
                        <div class="informacoes">
                            <h3>Order of the Sinking Star</h3>
                            <p>Explore mundos misteriosos e resolva quebra-cabeças desafiadores.</p>
                        </div>
                    </article>
                </div>
            </section>

        </section>
    </main>

    <footer>
        <p>2026 NextLore - Todos os direitos reservados.</p>
    </footer>
</body>

</html>