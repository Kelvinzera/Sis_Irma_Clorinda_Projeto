// =====================================================================
// TRIAGEM AJAX
// Cada requisição é independente e executa seus próprios eventos.
// =====================================================================

// ─────────────────────────────────────────────────────────────────────
// TRIAGEM (Aba 1 — tb_triagem)
// ─────────────────────────────────────────────────────────────────────

async function CadastrarTriagem() {

    if (NotificarCampos("tri_painel_geral")) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_TRIAGEM,

            internacao_id_triagem: transformarEmInteiro(PegarValor("tri_id_internacao")),
            tipo_triagem_id_triagem: ITEM_TRIAGEM_TIPO_ENTRADA,

            // Sinais vitais
            pressao_arterial_sistolica_triagem: PegarValor("tri_pa_sistolica") ? transformarEmInteiro(PegarValor("tri_pa_sistolica")) : null,
            pressao_arterial_diastolica_triagem: PegarValor("tri_pa_diastolica") ? transformarEmInteiro(PegarValor("tri_pa_diastolica")) : null,
            frequencia_cardiaca_triagem: PegarValor("tri_fc") ? transformarEmInteiro(PegarValor("tri_fc")) : null,
            temperatura_corporal_triagem: PegarValor("tri_temperatura") ? PegarValor("tri_temperatura").trim() : null,
            saturacao_oxigenio_triagem: PegarValor("tri_spo2") ? transformarEmInteiro(PegarValor("tri_spo2")) : null,
            glicemia_capilar_triagem: PegarValor("tri_glicemia") ? transformarEmInteiro(PegarValor("tri_glicemia")) : null,

            // Extensão: Triagem de Entrada (sinais de alerta e conduta)
            sinal_alerta_abstinencia_triagem_entrada: PegarValor("tri_sa_abstinencia") ? 1 : 0,
            sinal_alerta_psiquiatrico_triagem_entrada: PegarValor("tri_sa_psiquiatrico") ? 1 : 0,
            sinal_alerta_infeccioso_triagem_entrada: PegarValor("tri_sa_infeccioso") ? 1 : 0,

            conduta_alerta_triagem_entrada: (PegarValor("tri_conduta_alerta") || "").trim() || null,
            status_triagem_entrada: 0,

            // Avaliação geral
            nivel_consciencia_id_triagem: transformarEmInteiro(PegarValor("nivel_consciencia_triagem")),
            condicao_fisica_id_triagem: transformarEmInteiro(PegarValor("condicao_fisica_triagem")),
            condicao_psicologica_id_triagem: transformarEmInteiro(PegarValor("condicao_psicologica_triagem")),
            comportamento_id_triagem: transformarEmInteiro(PegarValor("comportamento_triagem")),
            emocional_id_triagem: transformarEmInteiro(PegarValor("emocional_triagem")),
            alimentacao_id_triagem: transformarEmInteiro(PegarValor("alimentacao_triagem")),
            sono_id_triagem: transformarEmInteiro(PegarValor("tri_sono")),
            estado_geral_id_triagem: transformarEmInteiro(PegarValor("estado_geral_triagem")),
            obs_geral_triagem: (PegarValor("obs_avaliacao_inicial_triagem") || "").trim()
        };

        try {
            Load();
            const response = await fetch(BASE_URL_API_PRONTUARIO(), {
                method: "post",
                headers: HEADER_COM_AUTENTICACAO(),
                body: JSON.stringify(dadosEnviar)
            });

            if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

            const objDados = await response.json();

            if (objDados == NAO_AUTORIZADO) {
                Sair();
                return;
            }

            if (objDados.result > 0) {

                document.getElementById("tri_id_triagem").value = objDados.result;
                Mensagem("Avaliação geral salva com sucesso!", COR_MSG_SUCESSO);

                document.getElementById('tri_aba_geral').classList.add('aba-concluida');

                Abas_Liberar('tri_abas');
                Abas_Proxima('tri_abas', 'tri_aba_geral');

            } else {

                MensagemProntuario(objDados.result);
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}


async function AtualizarTriagem() {
    const dadosEnviar = {
        endpoint: API_ATUALIZAR_TRIAGEM,

        internacao_id_triagem: transformarEmInteiro(PegarValor("tri_id_internacao")),
        tipo_triagem_id_triagem: transformarEmInteiro(PegarValor("tri_tipo_triagem_id")),

        // Sinais vitais
        pressao_arterial_sistolica_triagem: PegarValor("tri_pa_sistolica") ? transformarEmInteiro(PegarValor("tri_pa_sistolica")) : null,
        pressao_arterial_diastolica_triagem: PegarValor("tri_pa_diastolica") ? transformarEmInteiro(PegarValor("tri_pa_diastolica")) : null,
        frequencia_cardiaca_triagem: PegarValor("tri_fc") ? transformarEmInteiro(PegarValor("tri_fc")) : null,
        temperatura_corporal_triagem: PegarValor("tri_temperatura") ? PegarValor("tri_temperatura").trim() : null,
        saturacao_oxigenio_triagem: PegarValor("tri_spo2") ? transformarEmInteiro(PegarValor("tri_spo2")) : null,
        glicemia_capilar_triagem: PegarValor("tri_glicemia") ? transformarEmInteiro(PegarValor("tri_glicemia")) : null,

        // Extensão: Triagem de Entrada (sinais de alerta e conduta)
        sinal_alerta_abstinencia_triagem_entrada: PegarValor("tri_sa_abstinencia") ? 1 : 0,
        sinal_alerta_psiquiatrico_triagem_entrada: PegarValor("tri_sa_psiquiatrico") ? 1 : 0,
        sinal_alerta_infeccioso_triagem_entrada: PegarValor("tri_sa_infeccioso") ? 1 : 0,

        conduta_alerta_triagem_entrada: (PegarValor("tri_conduta_alerta") || "").trim() || null,
        status_triagem_entrada: 0,

        // Avaliação geral
        nivel_consciencia_id_triagem: transformarEmInteiro(PegarValor("nivel_consciencia_triagem")),
        condicao_fisica_id_triagem: transformarEmInteiro(PegarValor("condicao_fisica_triagem")),
        condicao_psicologica_id_triagem: transformarEmInteiro(PegarValor("condicao_psicologica_triagem")),
        comportamento_id_triagem: transformarEmInteiro(PegarValor("comportamento_triagem")),
        emocional_id_triagem: transformarEmInteiro(PegarValor("emocional_triagem")),
        alimentacao_id_triagem: transformarEmInteiro(PegarValor("alimentacao_triagem")),
        sono_id_triagem: transformarEmInteiro(PegarValor("tri_sono")),
        estado_geral_id_triagem: transformarEmInteiro(PegarValor("estado_geral_triagem")),
        obs_geral_triagem: (PegarValor("obs_avaliacao_inicial_triagem") || "").trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {

            document.getElementById("tri_id_triagem").value = objDados.result;

            Mensagem("Avaliação geral salva com sucesso!", COR_MSG_SUCESSO);

            TriagemEntrada_estado.abasConcluidas.add('geral');
            TriagemEntrada_El('tri_aba_geral').classList.add('aba-concluida');
            TriagemEntrada_LiberarAbas();

            const proxima = TriagemEntrada_ABAS[TriagemEntrada_ABAS.indexOf('geral') + 1];

            if (proxima) {
                TriagemEntrada_MostrarAba(proxima);
            }

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

/*
async function DetalharTriagem(idTriagem) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_TRIAGEM,
        id_triagem: transformarEmInteiro(idTriagem)
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result && typeof objDados.result === 'object') {
            const triagem = objDados.result;

            // EVENTO: Preenche os campos da Aba 1 na tela
            document.getElementById("tri_id_triagem").value = triagem.id_triagem;
            document.getElementById("tri_data").value = converterDataHoraParaInput(triagem.data_triagem);
            document.getElementById("tri_estado_geral").value = triagem.estado_geral_id_triagem;
            document.getElementById("tri_condicao_fisica").value = triagem.condicao_fisica_id_triagem;
            document.getElementById("tri_condicao_psicologica").value = triagem.condicao_psicologica_id_triagem;
            document.getElementById("tri_comportamento").value = triagem.comportamento_id_triagem;
            document.getElementById("tri_obs_comportamento").value = triagem.obs_comportamento_triagem;
            document.getElementById("tri_emocional").value = triagem.emocional_id_triagem;
            document.getElementById("tri_obs_emocional").value = triagem.obs_emocional_triagem;
            document.getElementById("tri_espiritual").value = triagem.espiritual_id_triagem;
            document.getElementById("tri_obs_espiritual").value = triagem.obs_espiritual_triagem;
            document.getElementById("tri_alimentacao").value = triagem.alimentacao_id_triagem;
            document.getElementById("tri_sono").value = triagem.sono_id_triagem;
            document.getElementById("tri_avaliacao_geral").value = triagem.avaliacao_geral_id_triagem;

            document.getElementById("tri_uso_medicamento").checked = (triagem.uso_medicamento_triagem == 1);

            if (typeof AtualizarAbaMedicamentosTriagem === 'function') {
                AtualizarAbaMedicamentosTriagem();
            }

            return triagem;
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            return null;
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
        return null;
    } finally {
        RemoverLoad();
    }
}
    */

// BLOCO EXCLUSIVO DE RECARREGAMENTO DO ESTADO DE TRIGEM DE ENTRADA
async function TriagemEntrada_CarregarProgressoEntrada() {
    const idInternacao = transformarEmInteiro(PegarValor("tri_id_internacao"));
    if (!idInternacao) return;

    try {
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "POST",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_BUSCAR_TRIAGEM_ENTRADA_INTERNACAO,
                internacao_id_triagem: idInternacao
            })
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const dados = objDados.result;
        if (!dados || !dados.triagem || !dados.triagem.id_triagem) {
            return; // Ainda não existe triagem de entrada: fica na Aba 1
        }

        // 1. Guarda o ID da triagem já iniciada
        document.getElementById("tri_id_triagem").value = dados.triagem.id_triagem;

        // 2. Preenche a Aba 1 (Avaliação geral + alertas/conduta)
        TriagemEntrada_PreencherAvaliacaoGeral(dados.triagem);

        // 3. Libera abas e marca concluídas conforme status_triagem_entrada (1 a 5)
        const statusAba = parseInt(dados.status_triagem_entrada || 0, 10);
        TriagemEntrada_AplicarEstadoAbas(statusAba);

        // 4. Posiciona na próxima aba a preencher
        TriagemEntrada_IrParaProximaAba(statusAba);
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    }
}

//preenchimento da primeira aba

function TriagemEntrada_PreencherAvaliacaoGeral(triagem) {
    if (!triagem) return;

    const setValor = (id, valor) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.value = valor !== null && valor !== undefined ? valor : "";
    };

    const setCheck = (id, valor) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.checked = Number(valor) === 1 || valor === true;
    };

    // Sinais vitais
    setValor("tri_pa_sistolica", triagem.pressao_arterial_sistolica_triagem);
    setValor("tri_pa_diastolica", triagem.pressao_arterial_diastolica_triagem);
    setValor("tri_fc", triagem.frequencia_cardiaca_triagem);
    setValor("tri_temperatura", triagem.temperatura_corporal_triagem);
    setValor("tri_spo2", triagem.saturacao_oxigenio_triagem);
    setValor("tri_glicemia", triagem.glicemia_capilar_triagem);

    // Sinais de alerta e conduta (tb_triagem_entrada)
    setCheck("tri_sa_abstinencia", triagem.sinal_alerta_abstinencia_triagem_entrada);
    setCheck("tri_sa_psiquiatrico", triagem.sinal_alerta_psiquiatrico_triagem_entrada);
    setCheck("tri_sa_infeccioso", triagem.sinal_alerta_infeccioso_triagem_entrada);
    setValor("tri_conduta_alerta", triagem.conduta_alerta_triagem_entrada);

    // Avaliação inicial (selects + observações)
    setValor("nivel_consciencia_triagem", triagem.nivel_consciencia_id_triagem);
    setValor("condicao_fisica_triagem", triagem.condicao_fisica_id_triagem);
    setValor("condicao_psicologica_triagem", triagem.condicao_psicologica_id_triagem);
    setValor("comportamento_triagem", triagem.comportamento_id_triagem);
    setValor("emocional_triagem", triagem.emocional_id_triagem);
    setValor("alimentacao_triagem", triagem.alimentacao_id_triagem);
    setValor("tri_sono", triagem.sono_id_triagem);
    setValor("estado_geral_triagem", triagem.estado_geral_id_triagem);
    setValor("obs_avaliacao_inicial_triagem", triagem.obs_geral_triagem);

    // Dispara 'change' nos selects para atualizar boxes de descrição caso você escute esse evento
    [
        "nivel_consciencia_triagem",
        "condicao_fisica_triagem",
        "condicao_psicologica_triagem",
        "comportamento_triagem",
        "emocional_triagem",
        "alimentacao_triagem",
        "tri_sono",
        "estado_geral_triagem"
    ].forEach(id => {
        const el = document.getElementById(id);
        if (el && el.value) {
            el.dispatchEvent(new Event("change", { bubbles: true }));
        }
    });
}


function TriagemEntrada_PreencherSubstancias(lista) {
    const container = document.getElementById("lista_linhas_substancias");
    if (!container || !Array.isArray(lista) || lista.length === 0) return;

    while (container.querySelectorAll(".linha-substancia").length < lista.length) {
        if (typeof AdicionarLinhaSubstancia !== "function") break;
        const antes = container.querySelectorAll(".linha-substancia").length;
        AdicionarLinhaSubstancia();
        if (container.querySelectorAll(".linha-substancia").length === antes) break;
    }

    const linhas = container.querySelectorAll(".linha-substancia");

    lista.forEach((item, idx) => {
        const linha = linhas[idx];
        if (!linha) return;

        const inputId = linha.querySelector(".sub-id-valor");
        const inputNome = linha.querySelector(".sub-nome-display");
        const selectVia = linha.querySelector(".sub-via");
        const selectFreq = linha.querySelector(".sub-frequencia");
        const inputData = linha.querySelector(".sub-ultimo-uso");
        const textareaObs = linha.querySelector(".sub-obs");
        const boxObs = linha.querySelector(".box-obs");

        if (inputId) inputId.value = item.substancia_id_triagem_substancia ?? item.id_substancia ?? "";
        if (inputNome) {
            inputNome.value = item.nome_substancia ?? item.descricao_substancia ?? item.substancia_nome ?? "";
        }
        if (selectVia) {
            selectVia.value = item.via_administracao_id_triagem_substancia ?? "";
            selectVia.dispatchEvent(new Event("change", { bubbles: true }));
        }
        if (selectFreq) {
            selectFreq.value = item.frequencia_id_triagem_substancia ?? "";
            selectFreq.dispatchEvent(new Event("change", { bubbles: true }));
        }
        if (inputData && item.ultimo_uso_triagem_substancia) {
            inputData.value = String(item.ultimo_uso_triagem_substancia).slice(0, 10);
        }
        if (textareaObs && item.obs_triagem_substancia) {
            textareaObs.value = item.obs_triagem_substancia;
            if (boxObs) boxObs.style.display = "block";
            if (typeof AtualizarStatusObs === "function") AtualizarStatusObs(textareaObs);
        }
    });
}

function TriagemEntrada_PreencherListasSalvas(dados) {
    if (!dados) return;

    if (Array.isArray(dados.substancias) && dados.substancias.length > 0) {
        TriagemEntrada_PreencherSubstancias(dados.substancias);
    }

    // Quando definir os campos das próximas abas, pluga aqui:
    // if (Array.isArray(dados.condicoes_saude) && dados.condicoes_saude.length > 0) { ... }
    // if (Array.isArray(dados.riscos) && dados.riscos.length > 0) { ... }
    // if (Array.isArray(dados.medicamentos) && dados.medicamentos.length > 0) { ... }
}

//-----internação
async function ListarTriagensInternacao(idInternacao, idTipoTriagem = 0) {

    const dadosEnviar = {

        endpoint: API_LISTAR_TRIAGEM_INTERNACAO,
        internacao_id_triagem: transformarEmInteiro(idInternacao),
        tipo_triagem_id_triagem: transformarEmInteiro(idTipoTriagem)
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (Array.isArray(objDados.result)) {
            // Ajustado para os nomes do funcoes.js
            if (typeof TriagemEntrada_estado !== 'undefined') {
                TriagemEntrada_estado.itens.substancias = objDados.result; // Troque 'substancias' pelo nome da aba em cada função
                if (typeof TriagemEntrada_Renderizar === 'function') {
                    TriagemEntrada_Renderizar('substancias'); // Troque 'substancias' pelo nome da aba em cada função
                }
            }

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            return [];
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
        return [];
    } finally {
        RemoverLoad();
    }
}

//---apoio cadastro triagem

async function SelecionarNivelConscienciaTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_NIVEL_CONSCIENCIA_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listaItens = objDados.result;
        const select = document.getElementById("nivel_consciencia_triagem");
        select.innerHTML = "<option value=''>Selecione o nível de consciência que condiz com o momento atual do paciente</option>";

        listaItens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("nivel_consciencia_triagem", "desc_nivel_consciencia_triagem");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function SelecionarCondicaoFisicaTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CONDICAO_FISICA_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista_itens = objDados.result;
        const select = document.getElementById("condicao_fisica_triagem");
        select.innerHTML = "<option value=''>Selecione a condição física do paciente</option>";

        lista_itens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("condicao_fisica_triagem", "desc_condicao_fisica_triagem");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function SelecionarCondicaoPsicologicaTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CONDICAO_PSICOLOGICA_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista_itens = objDados.result;
        const select = document.getElementById("condicao_psicologica_triagem");
        select.innerHTML = "<option value=''>Selecione a condição psicológica do paciente</option>";

        lista_itens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("condicao_psicologica_triagem", "desc_condicao_psicologica_triagem");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function SelecionarComportamentoTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_COMPORTAMENTO_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista_itens = objDados.result;
        const select = document.getElementById("comportamento_triagem");
        select.innerHTML = "<option value=''>Selecione o comportamento observado</option>";

        lista_itens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("comportamento_triagem", "desc_comportamento_triagem");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function SelecionarEmocionalTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_ESTADO_EMOCIONAL_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista_itens = objDados.result;
        const select = document.getElementById("emocional_triagem");
        select.innerHTML = "<option value=''>Selecione o estado emocional do paciente</option>";

        lista_itens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("emocional_triagem", "desc_emocional_triagem");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function SelecionarAlimentacaoTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_ALIMENTACAO_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista_itens = objDados.result;
        const select = document.getElementById("alimentacao_triagem");
        select.innerHTML = "<option value=''>Selecione o padrão alimentar do paciente</option>";

        lista_itens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("alimentacao_triagem", "desc_alimentacao_triagem");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function SelecionarSonoTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_SONO_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista_itens = objDados.result;
        const select = document.getElementById("tri_sono");
        select.innerHTML = "<option value=''>Selecione o padrão de sono do paciente</option>";

        lista_itens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("tri_sono", "desc_tri_sono");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function SelecionarEstadoGeralTriagem() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_ESTADO_GERAL_TRIAGEM,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const lista_itens = objDados.result;
        const select = document.getElementById("estado_geral_triagem");
        select.innerHTML = "<option value=''>Selecione o estado geral do paciente</option>";

        lista_itens.forEach((item) => {
            const opt = document.createElement("option");
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;
            opt.dataset.descricao = item.descricao_dominio_item || "";

            select.appendChild(opt);
        });

        VincularDescricaoSelect("estado_geral_triagem", "desc_estado_geral_triagem");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


// ─────────────────────────────────────────────────────────────────────
// SUBSTÂNCIAS (Aba 2 — tb_triagem_substancia)
// ─────────────────────────────────────────────────────────────────────

async function CadastrarTriagemSubstancia() {
    try {
        if (!NotificarCampos("lista_linhas_substancias")) return;

        const idTriagem = transformarEmInteiro(PegarValor("tri_id_triagem"));
        if (!idTriagem) {
            Mensagem("Triagem não identificada. Salve a avaliação geral primeiro.", COR_MSG_ERRO);
            return;
        }

        const substancias = ObterSubstanciasDasLinhas();

        if (MarcarSubstanciasDuplicadas()) {
            Mensagem("Não é permitido selecionar a mesma substância mais de uma vez.", COR_MSG_ATENCAO);
            return;
        }

        const dadosEnviar = {
            endpoint: API_CADASTRAR_TRIAGEM_SUBSTANCIA,
            triagem_id_substancia: idTriagem,
            substancias: substancias
        };

        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "POST",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1 || objDados.result > 0) {
            MostrarMensagem("Substâncias salvas com sucesso!", COR_MSG_SUCESSO);
            document.getElementById("tri_aba_substancias").classList.add("aba-concluida");
            Abas_Liberar("tri_abas");
            Abas_Proxima("tri_abas", "tri_aba_substancias");
        } else {
            MensagemProntuario(objDados.result);
        }
    } catch (error) {
        console.error("CadastrarTriagemSubstancia:", error);
        MostrarMensagem(MSG_ERRO, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}




async function AtualizarTriagemSubstancia(idUso) {
    const dadosEnviar = {
        endpoint: API_ATUALIZAR_TRIAGEM_SUBSTANCIA,
        id_uso_substancia: transformarEmInteiro(idUso),
        triagem_id_substancia: transformarEmInteiro(PegarValor("tri_id_triagem")),
        substancia_id_triagem_substancia: transformarEmInteiro(PegarValor("sub_substancia")),
        via_administracao_id_triagem_substancia: transformarEmInteiro(PegarValor("sub_via")),
        frequencia_id_triagem_substancia: transformarEmInteiro(PegarValor("sub_frequencia")),
        ultimo_uso_triagem_substancia: PegarValor("sub_ultimo_uso") || '',
        obs_triagem_substancia: (PegarValor("sub_obs") || '').trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.result == 1) {

            Mensagem("Substância atualizada!", COR_MSG_SUCESSO);
            $('#sub_modal').modal('hide');
            AjaxListarTriagemSubstancia(PegarValor("tri_id_triagem"));

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function ExcluirTriagemSubstancia(idUso) {
    const dadosEnviar = {
        endpoint: API_EXCLUIR_TRIAGEM_SUBSTANCIA,
        id_uso_substancia: transformarEmInteiro(idUso),
        triagem_id_substancia: transformarEmInteiro(PegarValor("tri_id_triagem"))
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            Mensagem("Substância removida!", COR_MSG_SUCESSO);
            $('#exc_modal').modal('hide');
            AjaxListarTriagemSubstancia(PegarValor("tri_id_triagem"));
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}



async function ListarTriagemSubstancia(idTriagem) {
    const dadosEnviar = {
        endpoint: API_LISTAR_TRIAGEM_SUBSTANCIA,
        triagem_id_substancia: transformarEmInteiro(idTriagem)
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (Array.isArray(objDados.result)) {
            // Ajustado para os nomes do funcoes.js
            if (typeof TriagemEntrada_estado !== 'undefined') {
                TriagemEntrada_estado.itens.substancias = objDados.result; // Troque 'substancias' pelo nome da aba em cada função
                if (typeof TriagemEntrada_Renderizar === 'function') {
                    TriagemEntrada_Renderizar('substancias'); // Troque 'substancias' pelo nome da aba em cada função
                }
            }


        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

//------apoio ao cadastro substancia

let cacheSubstanciasTriagem = [];
let linhaSubstanciaAtiva = null;

async function AbrirModalSubstancia(btn) {
    linhaSubstanciaAtiva = btn.closest(".linha-substancia");

    const dadosEnviar = {
        endpoint: API_DATALHAR_GRUPO_SUBSTANCIA
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "POST",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const registros = Array.isArray(objDados.result) ? objDados.result : [];

        // Mantém apenas linhas com item válido (valor_dominio_item ou id_dominio_item)
        cacheSubstanciasTriagem = registros.filter(r => r.valor_dominio_item || r.id_dominio_item);

        PreencherFiltroGrupoSubstancia(registros);
        RenderizarTabelaSubstanciasTriagem(cacheSubstanciasTriagem);

        const inputBusca = document.getElementById("filtro_sub_texto");
        const selectGrupo = document.getElementById("filtro_sub_grupo");
        if (inputBusca) inputBusca.value = "";
        if (selectGrupo) selectGrupo.value = "";

        const $modal = $("#triagem_substancia");
        if (!$modal.length) {
            console.error("Modal #triagem_substancia não encontrada");
            return;
        }

        $modal.one("shown.bs.modal", () => {
            if (inputBusca) inputBusca.focus();
        });

        $modal.modal("show");

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}


async function SelecionarViaAdmSubstancia() {
    const dadosEnviar = {
        endpoint: API_DATALHAR_VIA_ADM_SUBSTANCIA,
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "POST",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listaItens = Array.isArray(objDados.result) ? objDados.result : [];

        document.querySelectorAll("#lista_linhas_substancias .sub-via").forEach((select) => {
            PreencherSelectDominioSubstancia(select, listaItens, "Selecione...");
        });

        VincularDescricaoLinhaSubstancia();

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function SelecionarFrequenciaSubstancia() {
    const dadosEnviar = {
        endpoint: API_DATALHAR_FREQUENCIA_USO_SUBSTANCIA, // ajuste para sua constante de frequência
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "POST",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        const listaItens = Array.isArray(objDados.result) ? objDados.result : [];

        document.querySelectorAll("#lista_linhas_substancias .sub-frequencia").forEach((select) => {
            PreencherSelectDominioSubstancia(select, listaItens, "Selecione...");
        });

        VincularDescricaoLinhaSubstancia();

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

function PreencherSelectDominioSubstancia(selectEl, listaItens, placeholder = "Selecione...") {
    if (!selectEl) return;
    const valorAtual = selectEl.value;

    selectEl.innerHTML = `<option value="">${placeholder}</option>`;

    listaItens.forEach((item) => {
        const opt = document.createElement("option");
        opt.value = item.id_dominio_item;
        opt.text = item.valor_dominio_item;
        opt.dataset.descricao = item.descricao_dominio_item || "";
        selectEl.appendChild(opt);
    });

    if (valorAtual) {
        selectEl.value = valorAtual;
    }
}


// ─────────────────────────────────────────────────────────────────────
// CONDIÇÕES DE SAÚDE (Aba 3 — tb_triagem_condicao_saude)
// ─────────────────────────────────────────────────────────────────────

async function CadastrarTriagemCondicaoSaude() {
    const dadosEnviar = {
        endpoint: API_CADASTRAR_TRIAGEM_CONDICAO_SAUDE,
        triagem_id_condicao_saude: transformarEmInteiro(PegarValor("tri_id_triagem")),
        tipo_condicao_id_condicao_saude: transformarEmInteiro(PegarValor("cond_tipo")),
        em_tratamento_condicao_saude: PegarCheckbox("cond_em_tratamento"),
        obs_condicao_saude: (PegarValor("cond_obs") || '').trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            Mensagem("Condição de saúde adicionada!", COR_MSG_SUCESSO);
            $('#cond_modal').modal('hide');
            AjaxListarTriagemCondicaoSaude(PegarValor("tri_id_triagem"));
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function AtualizarTriagemCondicaoSaude(idCondicao) {

    const dadosEnviar = {

        endpoint: API_ATUALIZAR_TRIAGEM_CONDICAO_SAUDE,

        id_condicao_saude: transformarEmInteiro(idCondicao),
        triagem_id_condicao_saude: transformarEmInteiro(PegarValor("tri_id_triagem")),
        tipo_condicao_id_condicao_saude: transformarEmInteiro(PegarValor("cond_tipo")),
        em_tratamento_condicao_saude: PegarCheckbox("cond_em_tratamento"),
        obs_condicao_saude: (PegarValor("cond_obs") || '').trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            Mensagem("Condição atualizada!", COR_MSG_SUCESSO);
            $('#cond_modal').modal('hide');
            AjaxListarTriagemCondicaoSaude(PegarValor("tri_id_triagem"));

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function ExcluirTriagemCondicaoSaude(idCondicao) {
    const dadosEnviar = {
        endpoint: API_EXCLUIR_TRIAGEM_CONDICAO_SAUDE,
        id_condicao_saude: transformarEmInteiro(idCondicao),
        triagem_id_condicao_saude: transformarEmInteiro(PegarValor("tri_id_triagem"))
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            Mensagem("Condição removida!", COR_MSG_SUCESSO);
            $('#exc_modal').modal('hide');
            AjaxListarTriagemCondicaoSaude(PegarValor("tri_id_triagem"));
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function ListarTriagemCondicaoSaude(idTriagem) {
    const dadosEnviar = {
        endpoint: API_LISTAR_TRIAGEM_CONDICAO_SAUDE,
        triagem_id_condicao_saude: transformarEmInteiro(idTriagem)
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (Array.isArray(objDados.result)) {
            // Ajustado para os nomes do funcoes.js
            if (typeof TriagemEntrada_estado !== 'undefined') {
                TriagemEntrada_estado.itens.substancias = objDados.result; // Troque 'substancias' pelo nome da aba em cada função
                if (typeof TriagemEntrada_Renderizar === 'function') {
                    TriagemEntrada_Renderizar('substancias'); // Troque 'substancias' pelo nome da aba em cada função
                }
            }


        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

// ─────────────────────────────────────────────────────────────────────
// RISCOS (Aba 4 — tb_triagem_risco)
// ─────────────────────────────────────────────────────────────────────

async function CadastrarTriagemRisco() {

    const dadosEnviar = {

        endpoint: API_CADASTRAR_TRIAGEM_RISCO,
        triagem_id_triagem_risco: transformarEmInteiro(PegarValor("tri_id_triagem")),
        tipo_risco_id_triagem_risco: transformarEmInteiro(PegarValor("risco_tipo")),
        gravidade_id_triagem_risco: transformarEmInteiro(PegarValor("risco_gravidade")),
        obs_triagem_risco: (PegarValor("risco_obs") || '').trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.result == 1) {
            Mensagem("Risco adicionado!", COR_MSG_SUCESSO);
            $('#risco_modal').modal('hide');
            AjaxListarTriagemRisco(PegarValor("tri_id_triagem"));

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function AjaxAtualizarTriagemRisco(idRisco) {
    const dadosEnviar = {

        endpoint: API_ATUALIZAR_TRIAGEM_RISCO,
        id_triagem_risco: transformarEmInteiro(idRisco),
        triagem_id_triagem_risco: transformarEmInteiro(PegarValor("tri_id_triagem")),
        tipo_risco_id_triagem_risco: transformarEmInteiro(PegarValor("risco_tipo")),
        gravidade_id_triagem_risco: transformarEmInteiro(PegarValor("risco_gravidade")),
        obs_triagem_risco: (PegarValor("risco_obs") || '').trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.result == 1) {
            Mensagem("Risco atualizado!", COR_MSG_SUCESSO);
            $('#risco_modal').modal('hide');
            AjaxListarTriagemRisco(PegarValor("tri_id_triagem"));

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function ExcluirTriagemRisco(idRisco) {
    const dadosEnviar = {
        endpoint: API_EXCLUIR_TRIAGEM_RISCO,
        id_triagem_risco: transformarEmInteiro(idRisco),
        triagem_id_triagem_risco: transformarEmInteiro(PegarValor("tri_id_triagem"))
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            Mensagem("Risco removido!", COR_MSG_SUCESSO);
            $('#exc_modal').modal('hide');
            AjaxListarTriagemRisco(PegarValor("tri_id_triagem"));

        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function ListarTriagemRisco(idTriagem) {
    const dadosEnviar = {
        endpoint: API_LISTAR_TRIAGEM_RISCO,
        triagem_id_triagem_risco: transformarEmInteiro(idTriagem)
    };

    try {
        Load();

        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (Array.isArray(objDados.result)) {
            // Ajustado para os nomes do funcoes.js
            if (typeof TriagemEntrada_estado !== 'undefined') {
                TriagemEntrada_estado.itens.substancias = objDados.result; // Troque 'substancias' pelo nome da aba em cada função
                if (typeof TriagemEntrada_Renderizar === 'function') {
                    TriagemEntrada_Renderizar('substancias'); // Troque 'substancias' pelo nome da aba em cada função
                }
            }



        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

// ─────────────────────────────────────────────────────────────────────
// MEDICAMENTOS (Aba 5 — tb_triagem_medicamento)
// ─────────────────────────────────────────────────────────────────────

async function CadastrarTriagemMedicamento() {
    const dadosEnviar = {
        endpoint: API_CADASTRAR_TRIAGEM_MEDICAMENTO,
        triagem_id_triagem_medicamento: transformarEmInteiro(PegarValor("tri_id_triagem")),
        medicamento_id_triagem_medicamento: transformarEmInteiro(PegarValor("med_id")),
        dosagem_triagem_medicamento: (PegarValor("med_dosagem") || '').trim(),
        frequencia_id_triagem_medicamento: transformarEmInteiro(PegarValor("med_frequencia")),
        uso_continuo_triagem_medicamento: PegarCheckbox("med_uso_continuo"),
        obs_triagem_medicamento: (PegarValor("med_obs") || '').trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.result == 1) {
            Mensagem("Medicamento adicionado!", COR_MSG_SUCESSO);
            $('#med_modal').modal('hide');
            AjaxListarTriagemMedicamento(PegarValor("tri_id_triagem"));
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally { RemoverLoad(); }
}

async function AjaxAtualizarTriagemMedicamento(idMedicamento) {

    const dadosEnviar = {

        endpoint: API_ATUALIZAR_TRIAGEM_MEDICAMENTO,
        id_triagem_medicamento: transformarEmInteiro(idMedicamento),
        triagem_id_triagem_medicamento: transformarEmInteiro(PegarValor("tri_id_triagem")),
        medicamento_id_triagem_medicamento: transformarEmInteiro(PegarValor("med_id")),
        dosagem_triagem_medicamento: (PegarValor("med_dosagem") || '').trim(),
        frequencia_id_triagem_medicamento: transformarEmInteiro(PegarValor("med_frequencia")),
        uso_continuo_triagem_medicamento: PegarCheckbox("med_uso_continuo"),
        obs_triagem_medicamento: (PegarValor("med_obs") || '').trim()
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return; }

        if (objDados.result == 1) {
            Mensagem("Medicamento atualizado!", COR_MSG_SUCESSO);
            $('#med_modal').modal('hide');
            AjaxListarTriagemMedicamento(PegarValor("tri_id_triagem"));
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function ExcluirTriagemMedicamento(idMedicamento) {
    const dadosEnviar = {
        endpoint: API_EXCLUIR_TRIAGEM_MEDICAMENTO,
        id_triagem_medicamento: transformarEmInteiro(idMedicamento),
        triagem_id_triagem_medicamento: transformarEmInteiro(PegarValor("tri_id_triagem"))
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result == 1) {
            Mensagem("Medicamento removido!", COR_MSG_SUCESSO);
            $('#exc_modal').modal('hide');
            AjaxListarTriagemMedicamento(PegarValor("tri_id_triagem"));
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }
    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function ListarTriagemMedicamento(idTriagem) {
    const dadosEnviar = {
        endpoint: API_LISTAR_TRIAGEM_MEDICAMENTO,
        triagem_id_triagem_medicamento: transformarEmInteiro(idTriagem)
    };

    try {
        Load();

        const response = await fetch(BASE_URL_API_PRONTUARIO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (Array.isArray(objDados.result)) {
            // Ajustado para os nomes do funcoes.js
            if (typeof TriagemEntrada_estado !== 'undefined') {
                TriagemEntrada_estado.itens.substancias = objDados.result; // Troque 'substancias' pelo nome da aba em cada função
                if (typeof TriagemEntrada_Renderizar === 'function') {
                    TriagemEntrada_Renderizar('substancias'); // Troque 'substancias' pelo nome da aba em cada função
                }
            }


        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}