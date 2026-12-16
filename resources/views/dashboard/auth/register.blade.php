<section class="auth-card hidden" id="view-register">
        <h2>Criar sua conta</h2>
        <p class="sub">Leva menos de um minuto. Depois você cadastra sua oficina.</p>
        <form id="form-register">
          <label class="f"><span>Nome completo</span>
            <input class="input" name="name" type="text" required placeholder="Ex.: Carlos Silva" autocomplete="name">
          </label>
          <label class="f"><span>E-mail</span>
            <input class="input" name="email" type="email" required placeholder="voce@suaoficina.com.br" autocomplete="email">
          </label>
           <label class="f"><span>Senha</span>
              <input class="input" name="password" type="password" required minlength="8" placeholder="Mín. 8 caracteres" autocomplete="new-password">
            </label>  
              <label class="f"><span>Confirmar senha</span>
            <input class="input" name="password_confirmation" type="password" required minlength="8" placeholder="Digite a senha novamente" autocomplete="new-password">
          </label>
          <button class="btn primary" type="submit">Criar conta e continuar</button>
        </form>
        <p class="auth-alt">Já tem conta?
          <button type="button" onclick="showAuth('login')">Fazer login</button>
        </p>
      </section>


