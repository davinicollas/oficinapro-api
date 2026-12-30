<aside class="sidebar">
    <div class="brand">
      <div class="brand-mark"><svg class="ic" viewBox="0 0 24 24"><path d="M14.7 6.3a4.5 4.5 0 0 0-6 6L3 18l3 3 5.7-5.7a4.5 4.5 0 0 0 6-6L14 13l-3-3 3.7-3.7z"/></svg></div>
      <div><b>Oficina<em>Pro</em></b></div>
    </div>

    <button class="oficina-switch" onclick="showView('oficina')">
      <span class="avatar">AS</span>
      <span><b>Auto Center Silva</b><small>Belo Horizonte · MG</small></span>
      <svg class="ic" viewBox="0 0 24 24"><path d="m8 9 4-4 4 4M8 15l4 4 4-4"/></svg>
    </button>

    <nav class="side" aria-label="Principal">
      <span class="nav-label">Menu</span>
      <button data-nav="dashboard" onclick="showView('dashboard')"><svg class="ic" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>Dashboard</button>
      <button data-nav="ordens" onclick="showView('ordens')"><svg class="ic" viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4a3 3 0 0 1 6 0M9 11h6M9 15h4"/></svg>Ordens de serviço<span class="badge" id="sidebar-total-ordens">0</span></button>
      <button data-nav="clientes" onclick="showView('clientes')"><svg class="ic" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5M16 5.2a3.5 3.5 0 0 1 0 5.9M17.8 15.4c2 .6 3.3 2.2 3.8 4.6"/></svg>Clientes</button>
      <button data-nav="veiculos" onclick="showView('veiculos')"><svg class="ic" viewBox="0 0 24 24"><path d="M4 16 5.6 9.5A2 2 0 0 1 7.5 8h9a2 2 0 0 1 1.9 1.5L20 16M4 16h16M4 16v3M20 16v3M7 19a1.6 1.6 0 1 0 0-.01M17 19a1.6 1.6 0 1 0 0-.01M4 13h2.5M17.5 13H20"/></svg>Veículos</button>
      <span class="nav-label">Oficina</span>
      <button data-nav="oficina" onclick="showView('oficina')"><svg class="ic" viewBox="0 0 24 24"><path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M2 21h20M16 9h3a1 1 0 0 1 1 1v11M8 7h2M8 11h2M8 15h2"/></svg>Minha oficina</button>
    </nav>

    <div class="side-user">
      <span class="avatar user-avatar"></span>
      <span class="side-user-name"><b class="user-name" style="font-size: 12px;"></b><small>Conta conectada</small></span>
      <button class="icon-btn" title="Sair" aria-label="Sair" onclick="logout()"><svg class="ic" viewBox="0 0 24 24"><path d="M9 21H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3M16 17l5-5-5-5M21 12H9"/></svg></button>
    </div>
  </aside>
