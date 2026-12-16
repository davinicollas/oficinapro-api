<section class="auth-card" id="view-login">
        <h2>Bem-vindo de volta</h2>
        <p class="sub">Entre com sua conta para acessar sua oficina.</p>
        <form id="form-login">
          <label class="f"><span>E-mail</span>
            <input class="input" name="email" type="email" required value="" autocomplete="email">
          </label>
          <label class="f">
            <span class="pass-row">Senha <a href="#" onclick="return toast('Link de recuperação enviado para seu e-mail')">Esqueci minha senha</a></span>
            <input class="input" name="password" type="password" required value="" autocomplete="current-password">
          </label>
          <label class="check"><input type="checkbox" checked> Manter conectado neste aparelho</label>
          <button class="btn primary" type="submit">Entrar</button>
        </form>
        <p class="auth-alt">Ainda não tem conta?
          <button type="button" onclick="showAuth('register')">Criar conta grátis</button>
        </p>
      </section>
