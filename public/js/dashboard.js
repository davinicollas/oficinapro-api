/* ================= dados de exemplo (no Laravel viriam do banco) ================= */
var STATUS = {
    aberta: { label: "Aberta", pill: "aberta" },
    andamento: { label: "Em andamento", pill: "andamento" },
    peca: { label: "Aguardando peça", pill: "peca" },
    concluida: { label: "Concluída", pill: "concluida" },
};
var ORDENS = [
    /* {n:1048, cliente:'Maria Aparecida Santos', veiculo:'Onix LTZ 2021', placa:'RTA-8B13', servico:'Revisão dos 60 mil + pastilhas de freio', status:'aberta',    entrada:'15/12', previsao:'17/12', total:1240},
  {n:1047, cliente:'João Carlos Ferreira',   veiculo:'Gol 1.6 2019',   placa:'QPL-4F27', servico:'Troca do kit de embreagem',              status:'andamento', entrada:'14/12', previsao:'15/12', total:1850},
  {n:1046, cliente:'Carlos Eduardo Mendes',  veiculo:'Corolla XEi 2020',placa:'QNB-2D90',servico:'Amortecedores e buchas da suspensão',    status:'peca',      entrada:'13/12', previsao:'18/12', total:2360},
  {n:1045, cliente:'Ana Paula Rodrigues',    veiculo:'HB20 Comfort 2022',placa:'SCK-5E41',servico:'Ar-condicionado não gela',              status:'andamento', entrada:'13/12', previsao:'15/12', total:890},
  {n:1044, cliente:'Roberto Almeida Costa',  veiculo:'Sandero Expression 2018', placa:'PWR-7A08', servico:'Correia dentada e bomba d’água', status:'concluida', entrada:'11/12', previsao:'12/12', total:1120},
  {n:1043, cliente:'Fernanda Lima Oliveira', veiculo:'Uno Way 2017',   placa:'PYT-3C65', servico:'Motor de partida',                       status:'concluida', entrada:'10/12', previsao:'11/12', total:640},
  {n:1042, cliente:'Paulo Henrique Souza',   veiculo:'Saveiro Robust 2021', placa:'RJD-6H52', servico:'Falha na injeção eletrônica',       status:'andamento', entrada:'10/12', previsao:'16/12', total:975},
  {n:1041, cliente:'Juliana Castro Almeida', veiculo:'Prisma Joy 2019', placa:'QXS-1K74', servico:'Alinhamento e balanceamento',           status:'aberta',    entrada:'09/12', previsao:'16/12', total:180}
*/
];
var CLIENTES = [
    /*{nome:'Maria Aparecida Santos', cpf:'***.482.913-**', tel:'(31) 98765-4321', email:'maria.aparecida@email.com', veiculos:1, ultima:'#1048 · 15/12'},
  {nome:'João Carlos Ferreira',   cpf:'***.105.776-**', tel:'(31) 97654-3210', email:'joaocarlos.f@email.com',    veiculos:2, ultima:'#1047 · 14/12'},
  {nome:'Carlos Eduardo Mendes',  cpf:'***.339.201-**', tel:'(31) 96543-2109', email:'cadu.mendes@email.com',     veiculos:1, ultima:'#1046 · 13/12'},
  {nome:'Ana Paula Rodrigues',    cpf:'***.720.554-**', tel:'(31) 95432-1098', email:'anapaula.r@email.com',      veiculos:1, ultima:'#1045 · 13/12'},
  {nome:'Roberto Almeida Costa',  cpf:'***.618.340-**', tel:'(31) 94321-0987', email:'roberto.ac@email.com',      veiculos:3, ultima:'#1044 · 11/12'},
  {nome:'Fernanda Lima Oliveira', cpf:'***.264.809-**', tel:'(31) 93210-9876', email:'fernanda.lo@email.com',     veiculos:1, ultima:'#1043 · 10/12'}
*/
];
var VEICULOS = [
    /*{modelo:'Chevrolet Onix LTZ',      placa:'RTA-8B13', cliente:'Maria Aparecida Santos', ano:2021, cor:'Prata',   km:'61.240 km'},
  {modelo:'VW Gol 1.6 MSI',          placa:'QPL-4F27', cliente:'João Carlos Ferreira',   ano:2019, cor:'Branco',  km:'98.730 km'},
  {modelo:'Toyota Corolla XEi',      placa:'QNB-2D90', cliente:'Carlos Eduardo Mendes',  ano:2020, cor:'Preto',   km:'74.510 km'},
  {modelo:'Hyundai HB20 Comfort',    placa:'SCK-5E41', cliente:'Ana Paula Rodrigues',    ano:2022, cor:'Cinza',   km:'38.920 km'},
  {modelo:'Renault Sandero Expression', placa:'PWR-7A08', cliente:'Roberto Almeida Costa', ano:2018, cor:'Vermelho', km:'112.480 km'},
  {modelo:'Fiat Uno Way',            placa:'PYT-3C65', cliente:'Fernanda Lima Oliveira', ano:2017, cor:'Azul',    km:'129.300 km'}
*/
];
var OFICINAS = {
    /*silva: {
        nome: "Auto Center Silva",
        prop: "Carlos Silva",
        email: "contato@autocentersilva.com.br",
        tel: "(31) 98877-6655",
        cnpj: "12.345.678/0001-90",
        horario: "Seg a sex, 8h às 18h · Sáb, 8h às 12h",
        end: "Av. Cristiano Machado, 4500 — Cidade Nova",
        cidade: "Belo Horizonte",
        uf: "MG",
        cep: "31170-800",
    },
    centro: {
        nome: "Oficina do Centro",
        prop: "Carlos Silva",
        email: "contato@oficinadocentro.com.br",
        tel: "(31) 97766-5544",
        cnpj: "98.765.432/0001-10",
        horario: "Seg a sex, 8h às 17h30",
        end: "Rua Tiradentes, 1280 — Centro",
        cidade: "Contagem",
        uf: "MG",
        cep: "32041-310",
    },*/
};
var OFICINAS_API = [];

/* ================= helpers ================= */
function brl(v) {
    return v.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
}
function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#39;",
        }[c];
    });
}
var toastTimer;
function toast(msg) {
    var t = document.getElementById("toast");
    document.getElementById("toast-msg").textContent = msg;
    t.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
        t.classList.remove("show");
    }, 3200);
    return false;
}

/* ================= navegação ================= */
var TITULOS = {
    dashboard: ["Dashboard", "Auto Center Silva · terça-feira, 15 de dezembro"],
    ordens: [
        "Ordens de serviço",
        "Acompanhe o status de cada carro na oficina",
    ],
    "os-detalhe": ["Ordem de serviço", "Itens, valores e andamento do serviço"],
    clientes: ["Clientes", "Quem já passou pela sua oficina"],
    veiculos: ["Veículos", "Carros cadastrados e seus donos"],
    oficina: ["Minha oficina", "Dados cadastrais da oficina"],
};
function showView(name) {
    document.querySelectorAll("[data-view]").forEach(function (s) {
        s.classList.toggle("hidden", s.getAttribute("data-view") !== name);
    });
    document.querySelectorAll("[data-nav]").forEach(function (b) {
        var nav = b.getAttribute("data-nav");
        b.classList.toggle(
            "active",
            nav === name || (name === "os-detalhe" && nav === "ordens"),
        );
    });
    document.getElementById("page-title").textContent = TITULOS[name][0];
    document.getElementById("page-crumb").textContent = TITULOS[name][1];
    var caminhos = {
        dashboard: "/dashboard",
        ordens: "/dashboard/ordens",
        "os-detalhe": "/dashboard/ordens/detalhe",
        clientes: "/dashboard/clientes",
        veiculos: "/dashboard/veiculos",
        oficina: "/dashboard/oficina",
    };
    if (caminhos[name] && window.location.pathname !== caminhos[name]) {
        window.history.pushState({ tela: name }, "", caminhos[name]);
    }
    window.scrollTo({ top: 0 });
}
function showAuth(which) {
    document
        .getElementById("view-login")
        .classList.toggle("hidden", which !== "login");
    document
        .getElementById("view-register")
        .classList.toggle("hidden", which !== "register");
    window.scrollTo({ top: 0 });
}
function carregarResumoOficina() {
    var oficinaId = document.getElementById("select-oficina")?.value;
    if (!oficinaId) return;
    apiRequest("/ordens-servico/resumo?oficina_id=" + encodeURIComponent(oficinaId))
        .then(function (resumo) {
            var abertos = Number(resumo.ordens.aberta || 0) + Number(resumo.ordens.andamento || 0) + Number(resumo.ordens.peca || 0);
            var total = Number(resumo.total_ordens || 0);
            var setText = function (id, value) {
                var element = document.getElementById(id);
                if (element) element.textContent = value;
            };
            setText("dashboard-os-abertas", abertos);
            setText("dashboard-servicos", Number(resumo.total_servicos || 0));
            setText("dashboard-total-ordens", total + (total === 1 ? " ordem nesta oficina" : " ordens nesta oficina"));
            setText("sidebar-total-ordens", total);
            ["aberta", "andamento", "peca", "concluida"].forEach(function (status) {
                var quantidade = Number(resumo.ordens[status] || 0);
                setText("dashboard-status-" + status, quantidade);
                var barra = document.getElementById("dashboard-bar-" + status);
                if (barra) barra.style.width = (total ? quantidade * 100 / total : 0) + "%";
            });
        })
        .catch(function (error) { toast(error.message); });
}
function entrar(destino, usuario) {
    document.getElementById("auth-wrap").classList.add("hidden");
    document.getElementById("app-shell").classList.remove("hidden");
    document.getElementById("bottom-nav").classList.remove("hidden");
    if (usuario && usuario.name) {
        var nome = usuario.name.trim();
        var partesNome = nome.split(/\s+/).filter(Boolean);
        var iniciais = partesNome
            .slice(0, 2)
            .map(function (parte) {
                return parte.charAt(0).toLocaleUpperCase("pt-BR");
            })
            .join("");
        document.querySelectorAll(".user-name").forEach(function (elemento) {
            elemento.textContent = nome;
        });
        document.querySelectorAll(".user-avatar").forEach(function (elemento) {
            elemento.textContent = iniciais;
        });
    }
    apiRequest("/oficinas")
        .then(function (data) {
            OFICINAS_API = (data && data.oficinas) || [];
            var select = document.getElementById("select-oficina");
            if (select && OFICINAS_API.length) {
                select.innerHTML = OFICINAS_API.map(function (o) {
                    return (
                        '<option value="' +
                        o.id +
                        '">' +
                        esc(o.name) +
                        "</option>"
                    );
                }).join("");
                preencherOficina(select.value);
            }
            carregarClientes(1);
            carregarVeiculos(1);
            if (typeof carregarOrdens === "function") carregarOrdens();
            carregarResumoOficina();
        })
        .catch(function () {});
    showView(destino || "dashboard");
}
function logout() {
    apiRequest("/logout", { method: "POST" })
        .catch(function () {})
        .then(function () {
            localStorage.removeItem(API_TOKEN_KEY);
            document.getElementById("app-shell").classList.add("hidden");
            document.getElementById("bottom-nav").classList.add("hidden");
            document.getElementById("auth-wrap").classList.remove("hidden");
            showAuth("login");
            toast("Você saiu da conta. Até logo!");
        });
}
function toggleTheme() {
    var html = document.documentElement;
    var dark = html.getAttribute("data-theme") !== "dark";
    html.setAttribute("data-theme", dark ? "dark" : "light");
    document.getElementById("icon-moon").classList.toggle("hidden", dark);
    document.getElementById("icon-sun").classList.toggle("hidden", !dark);
}
var API_TOKEN_KEY = "oficinapro_token";
function apiRequest(path, options) {
    options = options || {};
    var headers = Object.assign(
        { Accept: "application/json", "Content-Type": "application/json" },
        options.headers || {},
    );
    var token = localStorage.getItem(API_TOKEN_KEY);
    if (token) headers.Authorization = "Bearer " + token;
    return fetch(
        "/api" + path,
        Object.assign({}, options, { headers: headers }),
    ).then(function (response) {
        return response
            .json()
            .catch(function () {
                return {};
            })
            .then(function (data) {
                if (!response.ok) {
                    var validation = data.errors
                        ? Object.keys(data.errors)
                              .map(function (k) {
                                  return data.errors[k][0];
                              })
                              .join(" ")
                        : "";
                    throw new Error(
                        validation ||
                            data.message ||
                            "Não foi possível concluir a operação.",
                    );
                }
                return data;
            });
    });
}
function formPayload(form) {
    return Object.fromEntries(new FormData(form).entries());
}
document.getElementById("select-oficina")?.addEventListener("change", carregarResumoOficina);
document.getElementById("form-login").addEventListener("submit", function (e) {
    e.preventDefault();
    apiRequest("/login", {
        method: "POST",
        body: JSON.stringify(formPayload(e.target)),
    })
        .then(function (data) {
            localStorage.setItem(API_TOKEN_KEY, data.token);
            entrar("dashboard", data.user);
            toast("Bem-vindo de volta!");
        })
        .catch(function (error) {
            toast(error.message);
        });
});
document
    .getElementById("form-register")
    .addEventListener("submit", function (e) {
        e.preventDefault();
        apiRequest("/register", {
            method: "POST",
            body: JSON.stringify(formPayload(e.target)),
        })
            .then(function (data) {
                localStorage.setItem(API_TOKEN_KEY, data.token);
                entrar("oficina", data.user);
                oficinaTab("cadastrar");
                toast("Conta criada! Agora cadastre sua oficina.");
            })
            .catch(function (error) {
                toast(error.message);
            });
    });

if (localStorage.getItem(API_TOKEN_KEY)) {
    document.getElementById("auth-wrap").classList.add("hidden");
    apiRequest("/user")
        .then(function (user) {
            entrar(window.INITIAL_VIEW || "dashboard", user);
            var nome = (user.name || "").split(" ")[0];
            if (nome) toast("Bem-vindo de volta, " + nome + "!");
        })
        .catch(function () {
            localStorage.removeItem(API_TOKEN_KEY);
            document.getElementById("auth-wrap").classList.remove("hidden");
            document.getElementById("app-shell").classList.add("hidden");
            document.getElementById("bottom-nav").classList.add("hidden");
            showAuth("login");
        });
}

window.addEventListener("popstate", function () {
    var telasPorCaminho = {
        "/": "dashboard",
        "/dashboard": "dashboard",
        "/dashboard/ordens": "ordens",
        "/dashboard/ordens/detalhe": "os-detalhe",
        "/dashboard/clientes": "clientes",
        "/dashboard/veiculos": "veiculos",
        "/dashboard/oficina": "oficina",
    };
    var tela = telasPorCaminho[window.location.pathname];
    if (
        tela &&
        !document.getElementById("app-shell").classList.contains("hidden")
    ) {
        showView(tela);
    }
});
