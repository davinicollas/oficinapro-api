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
        document.getElementById("of-uf").value = "MG";
        return;
    }

    var select = document.getElementById("select-oficina");
    if (select && select.value) preencherOficina(select.value);
}

function preencherOficina(id) {
    var oficina = OFICINAS_API.find(function (item) {
        return String(item.id) === String(id);
    });
    if (!oficina) return;

    document.getElementById("of-nome").value = oficina.name || "";
    document.getElementById("of-prop").value = oficina.proprietario || "";
    document.getElementById("of-email").value = oficina.email || "";
    document.getElementById("of-tel").value = oficina.tel || "";
    document.getElementById("of-cnpj").value = oficina.cnpj || "";
    document.getElementById("of-horario").value = oficina.horario || "";
    document.getElementById("of-end").value = oficina.end || "";
    document.getElementById("of-cidade").value = oficina.cidade || "";
    document.getElementById("of-uf").value = oficina.uf || "";
    document.getElementById("of-cep").value = oficina.cep || "";
}

function atualizarSelecaoOficinas(oficinaSelecionadaId) {
    var select = document.getElementById("select-oficina");
    if (!select) return;
    select.replaceChildren();
    OFICINAS_API.forEach(function (oficina) {
        var option = document.createElement("option");
        option.value = oficina.id;
        option.textContent = oficina.name;
        select.appendChild(option);
    });
    if (oficinaSelecionadaId) select.value = String(oficinaSelecionadaId);
}

document
    .getElementById("form-oficina")
    .addEventListener("submit", function (event) {
        event.preventDefault();
        var form = event.target;
        var cadastrar = document
            .getElementById("tab-cadastrar")
            .classList.contains("active");
        var select = document.getElementById("select-oficina");
        var id = select ? select.value : "";
        if (!cadastrar && !id) {
            toast("Selecione uma oficina para editar.");
            return;
        }

        var payload = {
            name: document.getElementById("of-nome").value.trim(),
            email: document.getElementById("of-email").value.trim(),
            proprietario: document.getElementById("of-prop").value.trim(),
            tel: document.getElementById("of-tel").value.trim(),
            cnpj: document.getElementById("of-cnpj").value.trim(),
            horario: document.getElementById("of-horario").value.trim(),
            end: document.getElementById("of-end").value.trim(),
            cidade: document.getElementById("of-cidade").value.trim(),
            uf: document.getElementById("of-uf").value,
            cep: document.getElementById("of-cep").value.trim(),
        };
        var submit = document.getElementById("oficina-salvar");
        submit.disabled = true;

        apiRequest(cadastrar ? "/cadastrarOficina" : "/oficinas/" + id, {
            method: cadastrar ? "POST" : "PUT",
            body: JSON.stringify(payload),
        })
            .then(function (response) {
                var saved = response.oficina;
                if (saved) {
                    var index = OFICINAS_API.findIndex(function (item) {
                        return String(item.id) === String(saved.id);
                    });
                    if (index === -1) OFICINAS_API.push(saved);
                    else OFICINAS_API[index] = saved;
                    atualizarSelecaoOficinas(saved.id);
                    preencherOficina(saved.id);
                    carregarClientes(1);
                    carregarVeiculos(1);
                }
                toast(
                    cadastrar
                        ? "Oficina cadastrada com sucesso!"
                        : "Dados da oficina atualizados!",
                );
                oficinaTab("editar");
                showView("dashboard");
            })
            .catch(function (error) {
                toast(error.message);
            })
            .finally(function () {
                submit.disabled = false;
            });
    });

/* ================= init ================= */
renderOS();
renderClientes();
renderVeiculos();
renderItens();
