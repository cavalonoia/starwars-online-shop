<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Império Galáctico</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
</head>
<body class="index-body">

  <header class="index-header">
    <div class="header-logo">
      <img src="images/StarWarsWhiteLogo.png" alt="Logo do Império" />
    </div>
    <div class="header-ordem66">
      <a href="sobre.php" onclick="ativarOrdem66()">ORDEM 66</a>
    </div>
    <div class="header-login">
      <a href="login.php" class="btn-sith">JÁ SOU SITH</a>
    </div>
  </header>

  <main class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="titulo-jedi">BEM-VINDO AO LADO NEGRO DA FORÇA</h1>
      <p class="subtexto">Vista-se com o poder do Império. A maior força da galáxia aguarda você.</p>
      <a href="cadastro.php" class="btn-cta">EXPLORAR CATÁLOGO IMPERIAL</a>
    </div>
  </main>


  <script>
    function ativarOrdem66() {
      alert("Ordem 66 ativada. Que a escuridão prevaleça.");
    }
  </script>

</body>
</html>
