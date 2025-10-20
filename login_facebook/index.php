<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>Login Facebook</title>    
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="center">
            <div class="logo">
                <h2>facebook</h2>
            </div>

            <!-- Formulário de Login -->
            <form method="post" class="form-login">
                <div class="form-element">
                    <p>E-mail ou Telefone:</p>
                    <input type="email" name="email" id="email" placeholder="E-mail ou Telefone" required>
                </div>

                <div class="form-element">
                    <p>Senha:<p>
                    <input type="password" name="senha" id="senha" placeholder="Senha" required>
                </div>

                <div class="form-element">
                    <input type="submit" name="acao" value="Entrar">
                </div>
                <div class="clear"></div>
            </form>
        </div>
    </header>

    <main>
        <section class="main">
            <div class="center">
                <!-- Lado Esquerdo: Texto e imagem -->
                <div class="img-pessoas">
                    <h3>O Facebook ajuda você a se conectar e compartilhar com as pessoas que fazem parte da sua vida.</h3>
                    <img src="img1.png" alt="Pessoas conectadas no Facebook" class="pessoas-bg">
                </div>

                <!-- Lado Direito: Criar Conta -->
                <div class="abrir-conta">
                    <h2>Abra sua conta</h2>
                    <h3>É gratuito e sempre será.</h3>

                    <form method="post" class="criar-conta">
                        <div class="w50">
                            <input type="text" name="nome" placeholder="Nome" required>
                        </div>
                        <div class="w50">
                            <input type="text" name="sobrenome" placeholder="Sobrenome" required>
                        </div>
                        <div class="w100">
                            <input type="email" name="email_cadastro" placeholder="E-mail" required>
                        </div>
                        <div class="w100">
                            <input type="password" name="senha_cadastro" placeholder="Senha" required>
                        </div>

                        <div class="w100">
                            <h3>Data de Nascimento</h3>
                            <select name="nascimento-dia" class="nascimento" required>
                                <?php for ($i = 1; $i <= 31; $i++) { ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php } ?>
                            </select>

                            <select name="nascimento-mes" class="nascimento" required>
                                <?php
                                    $meses = [
                                        'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
                                        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
                                    ];
                                    foreach ($meses as $i => $mes) {
                                        echo "<option value='".($i+1)."'>$mes</option>";
                                    }
                                ?>
                            </select>

                            <select name="nascimento-ano" class="nascimento" required>
                                <?php for ($i = 1940; $i <= date('Y'); $i++) { ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="w100">
                            <h3>Gênero</h3>
                            <div class="input-radio">
                                <input type="radio" id="masculino" name="sexo" value="masculino" required>
                                <label for="masculino">Masculino</label>
                            </div>
                            <div class="input-radio">
                                <input type="radio" id="feminino" name="sexo" value="feminino">
                                <label for="feminino">Feminino</label>
                            </div>
                            <div class="input-radio">
                                <input type="radio" id="personalizado" name="sexo" value="personalizado">
                                <label for="personalizado">Personalizado</label>
                            </div>
                        </div>

                        <div class="w50">
                            <input type="submit" name="acao_cadastro" value="Cadastre-se">
                        </div>
                        <div class="clear"></div>
                    </form>
                </div>
                <div class="clear"></div>
            </div>
        </section>

        <section class="linguas">
            <div class="center">
                <nav>
                    <ul>
                        <li><a class="selected" href="#">Português (Brasil)</a></li>
                        <li><a href="#">English (US)</a></li>
                        <li><a href="#">Español</a></li>
                        <li><a href="#">Français (France)</a></li>
                        <li><a href="#">Italiano</a></li>
                        <li><a href="#">Deutsch</a></li>
                        <li><a href="#">العربية</a></li>
                    </ul>
                </nav>
            </div>

            <div class="center">
                <nav>
                    <ul>
                        <li><a href="#">Cadastre-se</a></li>
                        <li><a href="#">Entrar</a></li>
                        <li><a href="#">Messenger</a></li>
                        <li><a href="#">Facebook Lite</a></li>
                    </ul>
                </nav>
            </div>
        </section>
    </main>
</body>
</html>
