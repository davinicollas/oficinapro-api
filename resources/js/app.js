import "./bootstrap";

const api = "/api";
const message = document.querySelector("#message");
const authBox = document.querySelector("#auth-box");
const landingCard = document.querySelector("#landing-card");
const profileBox = document.querySelector("#profile-box");
const profile = document.querySelector("#profile");
const tokenKey = "oficinapro_token";

function setMessage(text, success = false) {
    if (!message) return;

    message.textContent = text;
    message.className = `message${success ? " success" : ""}`;
}

async function request(path, options = {}) {
    const token = localStorage.getItem(tokenKey);
    const headers = {
        Accept: "application/json",
        "Content-Type": "application/json",
        ...options.headers,
    };

    if (token) headers.Authorization = `Bearer ${token}`;

    const response = await fetch(`${api}${path}`, { ...options, headers });
    const data = await response.json().catch(() => ({}));

    if (!response.ok)
        throw new Error(
            data.message || "Nao foi possivel concluir a operacao.",
        );

    return data;
}

function formData(form) {
    return Object.fromEntries(new FormData(form).entries());
}

document.querySelectorAll(".tab").forEach((tab) =>
    tab.addEventListener("click", () => {
        document
            .querySelectorAll(".tab")
            .forEach((item) => item.classList.remove("active"));
        document
            .querySelectorAll("#auth-box form")
            .forEach((form) => form.classList.add("hidden"));
        tab.classList.add("active");
        document.getElementById(tab.dataset.target).classList.remove("hidden");
        setMessage("");
    }),
);

const loginPanel = document.querySelector("#login-panel");
const editOficinaPanel = document.querySelector("#oficina-edit-panel");
const registerPanel = document.querySelector(
    "#register-panel, #oficina-register-panel",
);
const registerEndpoint =
    registerPanel?.id === "oficina-register-panel"
        ? "/cadastrarOficina"
        : "/register";

loginPanel?.addEventListener("submit", async (event) => {
    event.preventDefault();

    try {
        const data = await request("/login", {
            method: "POST",
            body: JSON.stringify(formData(event.target)),
        });
        localStorage.setItem(tokenKey, data.token);
        window.location.href = "/";
    } catch (error) {
        setMessage(error.message);
    }
});

registerPanel?.addEventListener("submit", async (event) => {
    event.preventDefault();

    try {
        const data = await request(registerEndpoint, {
            method: "POST",
            body: JSON.stringify(formData(event.target)),
        });
        if (data.token) {
            localStorage.setItem(tokenKey, data.token);
            window.location.href = "/";
            return;
        }

        localStorage.setItem(
            "oficinapro_oficina",
            JSON.stringify(data.oficina),
        );
        window.location.href = "/";
    } catch (error) {
        setMessage(error.message);
    }
});

document
    .querySelector("#orders-button")
    ?.addEventListener("click", async () => {
        try {
            const data = await request("/orders");
            setMessage(data.message, true);
        } catch (error) {
            setMessage(error.message);
        }
    });

document
    .querySelector("#cadastrarOficina-button")
    ?.addEventListener("click", async () => {
        try {
            const data = await request("/user");
            sessionStorage.setItem("oficinapro_proprietario", data.name);
            window.location.href = "/cadastrarOficina";
        } catch (error) {
            setMessage(error.message);
        }
    });

document
    .querySelector("#editarOficina-button")
    ?.addEventListener("click", () => {
        window.location.href = "/editarOficina";
    });

if (registerPanel?.id === "oficina-register-panel") {
    const proprietario = registerPanel.elements.namedItem("proprietario");
    const nomeProprietario = sessionStorage.getItem("oficinapro_proprietario");

    if (proprietario && nomeProprietario) {
        proprietario.value = nomeProprietario;
        sessionStorage.removeItem("oficinapro_proprietario");
    }
}

if (editOficinaPanel) {
    const seletorOficina = editOficinaPanel.elements.namedItem("oficina_id");
    let oficinasDisponiveis = [];

    const preencherCamposOficina = (idSelecionado) => {
        const oficina = oficinasDisponiveis.find(
            (item) => String(item.id) === String(idSelecionado),
        );
        if (!oficina) return;

        editOficinaPanel.elements.namedItem("name").value = oficina.name;
        editOficinaPanel.elements.namedItem("email").value = oficina.email;
        editOficinaPanel.elements.namedItem("proprietario").value =
            oficina.proprietario || "";
    };

    request("/oficinas")
        .then(({ oficinas }) => {
            oficinasDisponiveis = oficinas;
            seletorOficina.replaceChildren();

            if (!oficinasDisponiveis.length) {
                seletorOficina.add(
                    new Option("Nenhuma oficina cadastrada", ""),
                );
                editOficinaPanel
                    .querySelectorAll("input, button")
                    .forEach((element) => {
                        element.disabled = true;
                    });
                return;
            }

            oficinasDisponiveis.forEach((oficina) => {
                seletorOficina.add(new Option(oficina.name, oficina.id));
            });
            preencherCamposOficina(seletorOficina.value);
        })
        .catch((error) => setMessage(error.message));

    seletorOficina.addEventListener("change", () => {
        preencherCamposOficina(seletorOficina.value);
    });

    editOficinaPanel.addEventListener("submit", async (event) => {
        event.preventDefault();

        try {
            const oficinaId = seletorOficina.value;
            const payload = formData(editOficinaPanel);
            delete payload.oficina_id;
            const data = await request(`/oficinas/${oficinaId}`, {
                method: "PUT",
                body: JSON.stringify(payload),
            });
            setMessage(`Oficina "${data.oficina.name}" atualizada.`, true);
            window.location.href = "/";
        } catch (error) {
            setMessage(error.message);
        }
    });
}

async function showProfile() {
    if (!profile || !profileBox) return;

    const data = await request("/user");
    const { oficinas } = await request("/oficinas");
    const nomeUsuario = document.createElement("strong");
    nomeUsuario.textContent = `Usuario: ${data.name}`;

    const emailUsuario = document.createElement("span");
    emailUsuario.textContent = `E-mail: ${data.email}`;

    profile.replaceChildren(
        nomeUsuario,
        document.createElement("br"),
        emailUsuario,
    );

    if (oficinas.length) {
        const listaOficinas = document.createElement("span");
        listaOficinas.textContent = `Oficinas: ${oficinas.map((item) => item.name).join(", ")}`;
        profile.append(document.createElement("br"), listaOficinas);
    }

    authBox?.classList.add("hidden");
    landingCard?.classList.add("hidden");
    profileBox.classList.remove("hidden");
}

document
    .querySelector("#logout-button")
    ?.addEventListener("click", async () => {
        try {
            await request("/logout", { method: "POST" });
        } finally {
            localStorage.removeItem(tokenKey);
            localStorage.removeItem("oficinapro_oficina");
            profileBox.classList.add("hidden");
            authBox?.classList.remove("hidden");
            landingCard?.classList.remove("hidden");
            setMessage("Sessao encerrada.", true);
        }
    });

if (localStorage.getItem(tokenKey) && profile && profileBox) {
    showProfile().catch(() => localStorage.removeItem(tokenKey));
}
