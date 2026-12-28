/* ================= oficina ================= */
function oficinaTab(which) {
    var cadastrar = which === "cadastrar";
    document
        .getElementById("tab-cadastrar")
        .classList.toggle("active", cadastrar);
    document
        .getElementById("tab-editar")
        .classList.toggle("active", !cadastrar);
    document
        .getElementById("campo-select-oficina")
        .classList.toggle("hidden", cadastrar);
    document.getElementById("oficina-titulo").textContent = cadastrar
        ? "Cadastrar nova oficina"
        : "Dados da oficina";
    document.getElementById("oficina-sub").textContent = cadastrar
        ? "Uma conta pode ter mais de uma oficina. Preencha os dados da nova unidade."
        : "Essas informações aparecem nas ordens de serviço impressas.";
    document.getElementById("oficina-salvar").textContent = cadastrar
        ? "Cadastrar oficina"
        : "Salvar alterações";
    if (cadastrar) {
        [
            "of-nome",
            "of-prop",
            "of-email",
            "of-tel",
            "of-cnpj",
            "of-end",
            "of-cidade",
            "of-cep",
        ].forEach(function (id) {
            document.getElementById(id).value = "";
        });
        document.getElementById("of-horario").value = "Seg a sex, 8h às 18h";
    } else {
        preencherOficina(document.getElementById("select-oficina").value);
    }
}
function preencherOficina(key) {
    var o = OFICINAS_API.filter(function (item) {
        return String(item.id) === String(key);
    })[0];
    if (o) {
        document.getElementById("of-nome").value = o.name || "";
        document.getElementById("of-prop").value = o.proprietario || "";
        document.getElementById("of-email").value = o.email || "";
        document.getElementById("of-tel").value = o.tel || "";
        document.getElementById("of-cnpj").value = o.cnpj || "";
        document.getElementById("of-horario").value = o.horario || "";
        document.getElementById("of-end").value = o.end || "";
        document.getElementById("of-cidade").value = o.cidade || "";
        document.getElementById("of-uf").value = o.uf || "";
        document.getElementById("of-cep").value = o.cep || "";
    }
    return;
}

document
    .getElementById("form-oficina")
    .addEventListener("submit", function (e) {
        e.preventDefault();
        var cadastrar = document
            .getElementById("tab-cadastrar")
            .classList.contains("active");
        var payload = {
            name: document.getElementById("of-nome").value,
            email: document.getElementById("of-email").value,
            proprietario: document.getElementById("of-prop").value,
            tel: document.getElementById("of-tel").value,
            cnpj: document.getElementById("of-cnpj").value,
            horario: document.getElementById("of-horario").value,
            end: document.getElementById("of-end").value,
            cidade: document.getElementById("of-cidade").value,
            uf: document.getElementById("of-uf").value,
            cep: document.getElementById("of-cep").value,
        };
        var id = document.getElementById("select-oficina").value;
        apiRequest(cadastrar ? "/cadastrarOficina" : "/oficinas/" + id, {
            method: cadastrar ? "POST" : "PUT",
            body: JSON.stringify(payload),
        })
            .then(function (data) {
                toast(
                    cadastrar
                        ? "Oficina cadastrada com sucesso!"
                        : "Dados da oficina atualizados!",
                );
                if (data.oficina) {
                    OFICINAS_API.push(data.oficina);
                    carregarClientes(1);
                }
                if (cadastrar) {
                    oficinaTab("editar");
                }
                showView("dashboard");
            })
            .catch(function (error) {
                toast(error.message);
            });
    });

/* ================= init ================= */
renderOS();
renderClientes();
renderVeiculos();
renderItens(ITENS_PADRAO);
