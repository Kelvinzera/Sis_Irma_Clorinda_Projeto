/**
 * Clona a primeira linha de um container, limpa campos/estados visuais
 * e aplica o valor padrão (data-default) quando existir.
 */
function ClonarLinha(containerSelector, linhaSelector, aoClonarCallback) {
    const container = document.querySelector(containerSelector);
    if (!container) return null;

    const primeiraLinha = container.querySelector(linhaSelector);
    if (!primeiraLinha) return null;

    const novaLinha = primeiraLinha.cloneNode(true);

    novaLinha.querySelectorAll("input, select, textarea").forEach(el => {
        if (el.type === "checkbox" || el.type === "radio") {
            el.checked = el.dataset.default === "1" || el.dataset.default === "true";
        } else if (el.dataset.default !== undefined) {
            el.value = el.dataset.default;
        } else {
            el.value = "";
        }
    });

    novaLinha.querySelectorAll(".is-invalid, .is-valid").forEach(el => {
        el.classList.remove("is-invalid", "is-valid");
    });

    const btnRemover = novaLinha.querySelector(".js-btn-remover");
    if (btnRemover) {
        btnRemover.disabled = false;
    }

    const boxDesc = novaLinha.querySelector(".js-box-desc");
    if (boxDesc) {
        boxDesc.classList.add("d-none");
        boxDesc.querySelectorAll(".js-item-desc").forEach(item => {
            item.classList.add("d-none");
            item.classList.remove("mt-1");
            const titulo = item.querySelector(".js-desc-titulo");
            const texto = item.querySelector(".js-desc-texto");
            if (titulo) titulo.textContent = "";
            if (texto) texto.textContent = "";
        });
    }

    const boxObs = novaLinha.querySelector(".js-box-obs");
    if (boxObs) {
        boxObs.style.display = "none";
    }

    const btnObs = novaLinha.querySelector(".js-toggle-obs");
    if (btnObs) {
        btnObs.classList.remove("btn-info", "text-white", "btn-outline-info");
        btnObs.classList.add("btn-light", "btn-outline-secondary");
    }

    if (typeof aoClonarCallback === "function") {
        aoClonarCallback(novaLinha);
    }

    container.appendChild(novaLinha);
    return novaLinha;
}

/**
 * Remove uma linha mantendo sempre ao menos 1 linha no container.
 */
function RemoverLinha(btn, linhaSelector = ".linha-item") {
    const linha = btn.closest(linhaSelector);
    if (!linha || !linha.parentElement) return;

    if (linha.parentElement.querySelectorAll(linhaSelector).length > 1) {
        linha.remove();
    }
}

/**
 * Abre/fecha a gaveta de observação da linha e foca o campo ao abrir.
 */
function ToggleObservacaoLinha(btn, linhaSelector = ".linha-item") {
    const linha = btn.closest(linhaSelector);
    if (!linha) return;

    const boxObs = $(linha).find(".js-box-obs");
    if (!boxObs.length) return;

    boxObs.slideToggle(180, function () {
        if (boxObs.is(":visible")) {
            const campo = linha.querySelector(".js-campo-obs");
            if (campo) campo.focus();
        }
    });
}

/**
 * Atualiza a cor do botão de observação quando há texto digitado.
 */
function AtualizarStatusObservacaoLinha(campo, linhaSelector = ".linha-item") {
    const linha = campo.closest(linhaSelector);
    if (!linha) return;

    const btnObs = linha.querySelector(".js-toggle-obs");
    if (!btnObs) return;

    const temTexto = campo.value.trim().length > 0;
    btnObs.classList.toggle("btn-info", temTexto);
    btnObs.classList.toggle("text-white", temTexto);
    btnObs.classList.toggle("btn-light", !temTexto);
}

/**
 * Exibe a descrição (data-descricao do option selecionado) abaixo da linha
 * para qualquer select marcado com .js-select-desc e data-desc-target="..."".
 */
function AtualizarDescricaoSelectLinha(selectEl, linhaSelector = ".linha-item") {
    const linha = selectEl.closest(linhaSelector);
    if (!linha) return;

    const boxDesc = linha.querySelector(".js-box-desc");
    if (!boxDesc) return;

    const targetClass = selectEl.dataset.descTarget;
    const itemDesc = targetClass ? boxDesc.querySelector("." + targetClass) : null;

    if (itemDesc) {
        const opt = selectEl.selectedIndex > 0 ? selectEl.options[selectEl.selectedIndex] : null;
        const descricao = opt ? (opt.dataset.descricao || "").trim() : "";

        const tituloEl = itemDesc.querySelector(".js-desc-titulo");
        const textoEl = itemDesc.querySelector(".js-desc-texto");

        if (descricao) {
            if (tituloEl) tituloEl.textContent = opt.text.trim();
            if (textoEl) textoEl.textContent = descricao;
            itemDesc.classList.remove("d-none");
        } else {
            if (tituloEl) tituloEl.textContent = "";
            if (textoEl) textoEl.textContent = "";
            itemDesc.classList.add("d-none");
        }
    }

    const itensVisiveis = Array.from(boxDesc.querySelectorAll(".js-item-desc")).filter(
        el => !el.classList.contains("d-none")
    );

    itensVisiveis.forEach((el, idx) => {
        el.classList.toggle("mt-1", idx > 0);
    });

    boxDesc.classList.toggle("d-none", itensVisiveis.length === 0);
}

/**
 * Registra os eventos uma única vez por delegação.
 */
function IniciarDinamicaLinhasTriagem() {
    $(document)
        .off("change.triagemLinhaDesc", ".js-select-desc")
        .on("change.triagemLinhaDesc", ".js-select-desc", function () {
            AtualizarDescricaoSelectLinha(this);
        });

    $(document)
        .off("input.triagemLinhaObs", ".js-campo-obs")
        .on("input.triagemLinhaObs", ".js-campo-obs", function () {
            AtualizarStatusObservacaoLinha(this);
        });
}