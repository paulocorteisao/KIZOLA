<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet" href="../styles/index.css">
    <title>Login</title>
    <link rel="stylesheet" href="../styles/global.css">
</head>
<body>
     <nav>
    <div class="logo">
  
    <span ><strong class="name">Kizola</strong> <br> <small>DOAR · TRANSFORMAR</small></span>
  
    </div> 

    <div class="button-nav">
        <a href="./login.php"> <button class="login">Login</button></a>
       <a href="./cadastro.php"> <button class="cadastro">Cadastrar</button></a>
    </div>
    </nav>

    <section class="home">
       
         <div class="description">
            <div class="titulo">Kizola</div>

            <div class="text">
                <h1>
                    Cada doação  <br> deixa uma  <br> marca no   <br> mundo.
                </h1>
            </div>
            <div class="desen">
                <span>Faça login e continue fazendo a diferença. Seus <br> pontos e seu impacto estão esperando por você.</span>
            </div>
        </div>
       </div>
        <div class="card-login">
           <div class="car-login-2">

             <h1>Bem-vindo de volta</h1>
            <strong class="s-login">Novo na Kizola? <a href="./cadastro.php"><small class="sl-login">Cadastre-se gratuitamente.</small>.</a></strong>
         <form action="../../Back-end/config/processar_login.php" method="POST">
              <div class="label-new">  <label for="" id="label-1">Email</label></div>
                <input type="email" name="email" id="" placeholder="you@gmail.com">
               <div class="label-new"> <label for="" id="label-2">Password</label></div>
                <input type="password" name="senha" id="" placeholder="Enter your password">
                  <label class="checkbox-label">
                    <input type="checkbox" name="terms" required>

                    <span>
                        Remember
                    </span>
                </label>
                <button type="submit" class="button-entrar">sign in</button>

               <div class="divider">
    <div class="line"></div>
    <span>Ou continue com</span>
    <div class="line"></div>
              </div>
                <div class="opcoes-login">
                    <button>Google</button>
                    <button>Facebook</button>
                </div>
            </form>
           </div>
        </div>

      
    </section>
    <fieldset></fieldset>
      <footer>
            <div class="logo-footer"><div class="logo">
  
    <span ><strong class="name">Kizola</strong> <br> <small>DOAR · TRANSFORMAR</small></span>
  
    </div> </div>
            <div class="frase-footer"><span>Doar é uma maneira simples de mudar vidas.</span></div>
            <div class="ano-footer"><span>© 2026 Kizola. Feito com carinho.</span></div>
        </footer>


    
</body>
</html>