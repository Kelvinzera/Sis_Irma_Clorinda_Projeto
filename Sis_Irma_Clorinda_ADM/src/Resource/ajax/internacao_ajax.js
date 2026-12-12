// =====================================================================
// INTERNACAO AJAX
// Cada requisição trata seus próprios eventos e atualizações de tela.
// =====================================================================

// ─────────────────────────────────────────────────────────────────────
// ADMISSÃO — Cadastra e redireciona para a triagem
// ─────────────────────────────────────────────────────────────────────
async function CadastrarInternacao() {
    const dadosEnviar = {
        endpoint: API_CADASTRAR_INTERNACAO,
        paciente_id: transformarEmInteiro(PegarValor("paciente_internacao")),
        pessoa_responsavel_id: transformarEmInteiro(PegarValor("responsavel_internacao")),
        modalidade_internacao_id: transformarEmInteiro(PegarValor("modalidade_internacao")),
        motivo_entrada_id: transformarEmInteiro(PegarValor("motivo_gatilho_entrada_internacao")),
        origem_encaminhamento_id: transformarEmInteiro(PegarValor("origem_encaminhamento_internacao")),
        data_entrada: converterDataHoraParaBackend(PegarValor("adm_data_entrada"))
    };

    try {
        
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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

        // Se o result for > 0, é o ID da internação recém-criada
        if (objDados.result > 0) {
            Mensagem("Internação registrada. Iniciando triagem…", COR_MSG_SUCESSO);

            // Redireciona para a listagem de internações
            window.location.href = 'prontuario_internacao.php';

        } else {
            // Retornou negativo (ex: PACIENTE_JA_INTERNADO = -7)
            Mensagem(ProntuarioMsgRetorno(objDados.result), COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
       
    }
}

// ─────────────────────────────────────────────────────────────────────
// ALTA — Atualiza a internação e recarrega a tela (quando a tela de alta existir)
// ─────────────────────────────────────────────────────────────────────
async function AjaxAtualizarInternacao() {
    const dadosEnviar = {
        endpoint: API_ATUALIZAR_INTERNACAO,
        id: transformarEmInteiro(PegarValor("alt_id_internacao")),
        motivo_saida_id: transformarEmInteiro(PegarValor("alt_motivo_saida")),
        data_saida: converterDataHoraParaBackend(PegarValor("alt_data_saida"))
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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
            Mensagem("Alta registrada com sucesso!", COR_MSG_SUCESSO);

            // Evento específico: Se tiver modal, fecha. Se tiver lista, recarrega.
            // (Ajustar os IDs quando a tela internacao_alta.php for criada)
            if (document.getElementById('alt_formulario')) {
                // window.location.href = 'internacoes.php'; // Exemplo de redirecionamento
            } else {
                // Se for um modal na listagem:
                // $('#modalAlta').modal('hide');
                // FiltrarListaInternacoes();
            }
        } else {
            Mensagem(ProntuarioMsgRetorno(objDados.result), COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

// ─────────────────────────────────────────────────────────────────────
// DETALHAR — Pega os dados e preenche a ficha nas telas
// ─────────────────────────────────────────────────────────────────────
async function AjaxDetalharInternacao(id) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_INTERNACAO,
        id: transformarEmInteiro(id)
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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
            const ficha = objDados.result;

            // Evento específico: preencher a tela (verifica se o ID existe na página atual)

            // Na tela de triagem (prontuario_triagem_entrada.php)
            if (document.getElementById('tri_paciente_nome')) {
                document.getElementById('tri_paciente_nome').textContent = ficha.paciente_nome;
                document.getElementById('tri_internacao_id').textContent = '#' + ficha.id_internacao;
                document.getElementById('tri_internacao_entrada').textContent = ficha.data_entrada;
                document.getElementById('tri_internacao_motivo').textContent = ficha.motivo_entrada_descricao;
            }

            // Na tela do prontuário (prontuario_dashboard.php)
            if (document.getElementById('pron_paciente_nome')) {
                document.getElementById('pron_paciente_nome').textContent = ficha.paciente_nome;
                document.getElementById('pron_responsavel_nome').textContent = ficha.responsavel_nome;
                document.getElementById('pron_internacao_id').textContent = '#' + ficha.id_internacao;
                document.getElementById('pron_data_entrada').textContent = ficha.data_entrada;
                document.getElementById('pron_dias_internacao').textContent = ficha.dias_internacao;
                document.getElementById('pron_motivo_entrada').textContent = ficha.motivo_entrada_descricao;
                document.getElementById('pron_situacao').textContent = ficha.status_descricao;
            }

            return ficha; // Retorna para caso o controller precise fazer algo a mais

        } else {
            Mensagem(ProntuarioMsgRetorno(objDados.result), COR_MSG_ERRO);
            return null;
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
        return null;
    } finally {
        RemoverLoad();
    }
}

// ─────────────────────────────────────────────────────────────────────
// LISTAR — Busca os dados e renderiza a tabela
// ─────────────────────────────────────────────────────────────────────
async function ListarInternacoes() {

    const dadosEnviar = {
        endpoint: API_LISTAR_INTERNACAO,
    };

    try {
        
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });


        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados)

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.status == "SUCESSO") {
            let listaInternacoesCache = objDados.result;   // <-- adiciona só isso
            RenderizarTabelaInternacoes(listaInternacoesCache);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)

        } else {
            console.error("Erro em ListarInternacoes:", error);
            Mensagem(error.message, COR_MSG_ERRO);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        
    }
}




async function TriagemEntrada_CarregarFicha() {

    const id = Number(new URLSearchParams(window.location.search).get("id_internacao"));
    const idInternacao = Number.isInteger(id) && id > 0 ? id : 0;

    if (!idInternacao) {
        Mensagem("Internação não informada.", COR_MSG_ERRO);
        return false;
    }

    document.getElementById("tri_id_internacao").value = idInternacao;

    const dadosEnviar = {
        endpoint: API_LISTAR_INTERNACAO,
        id_internacao: TriagemEntrada_IdInternacao(),
    };

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar),
        });

        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return false;
        }

        if (objDados.status != "SUCESSO") {
            Mensagem(MSG_ERRO, COR_MSG_ERRO);
            return false;
        }

        const lista = Array.isArray(objDados.result) ? objDados.result : [];
        const item = lista.find((registro) => Number(registro.id_internacao) === idInternacao);

        if (!item) {
            Mensagem("Internação não encontrada.", COR_MSG_ERRO);
            return false;
        }

        const textoResponsavel = item.responsavel_nome
            ? `${item.responsavel_nome}${item.responsavel_telefone ? ` (${item.responsavel_telefone})` : ""}`
            : "-";

        const diasInternacao = item.dias_internacao !== null && item.dias_internacao !== undefined
            ? `${item.dias_internacao} ${Number(item.dias_internacao) === 1 ? "dia" : "dias"}`
            : "-";

        document.getElementById("tri_ctx_paciente").textContent = item.paciente_nome ?? "-";
        document.getElementById("tri_ctx_internacao").textContent = item.id_internacao ? `#${item.id_internacao}` : "-";
        document.getElementById("tri_ctx_entrada").textContent = item.data_entrada ?? "-";
        document.getElementById("tri_ctx_motivo").textContent = item.motivo_entrada_nome ?? "-";
        document.getElementById("tri_ctx_modalidade").textContent = item.modalidade_internacao_nome ?? "-";
        document.getElementById("tri_ctx_status").textContent = item.status_nome ?? "-";
        document.getElementById("tri_ctx_origem").textContent = item.origem_encaminhamento_nome ?? "-";
        document.getElementById("tri_ctx_dias").textContent = diasInternacao;
        document.getElementById("tri_ctx_responsavel").textContent = textoResponsavel;
        document.getElementById("tri_banner_link").href = "prontuario.php?internacao=" + item.id_internacao;


        return true;
    } catch (error) {
        console.error("Erro em TriagemEntrada_CarregarFicha:", error);
        Mensagem(error.message, COR_MSG_ERRO);
        return false;
    } finally {
        RemoverLoad();
    }
}


//------ funções de apoio (aqui as URLs vão mudar)

async function SelecionarStatusInternacao() {
    const dadosEnviar = {
        endpoint: API_DATALHAR_STATUS_INTERNACAO,
    };

    console.log(dadosEnviar);

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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

        const listar_paciente = objDados.result;

        const select_paciente = document.getElementById("status_internacao");
        select_paciente.innerHTML = "<option value=''>Selecione</option>";

        listar_paciente.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_paciente.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function SelecionarPacienteInternacao() {
    const dadosEnviar = {
        endpoint: API_DATALHAR_PACIENTE_INTERNACAO,
    };

    console.log(dadosEnviar);

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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

        const listar_paciente = objDados.result;

        const select_paciente = document.getElementById("paciente_internacao");
        select_paciente.innerHTML = "<option value=''>Selecione</option>";

        listar_paciente.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.pessoa_id_paciente;
            opt.text = item.nome_paciente;

            // Armazena os dados do paciente na própria option
            opt.dataset.pessoaId = item.pessoa_id_paciente;
            opt.dataset.statusId = item.status_id_paciente;
            opt.dataset.nome = item.nome_paciente;
            opt.dataset.cpf = item.cpf || '';
            opt.dataset.rg = item.rg || '';
            opt.dataset.nascimento = item.data_nascimento || '';
            opt.dataset.status = item.nome_status_paciente || '';
            opt.dataset.obs = item.obs_paciente || '';

            select_paciente.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function SelecionarPessoaResponsavel() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_PESSOA_RESPONSAVEL_PACIENTE,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_PACIENTE(), {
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

        const listar_pessoa = objDados.result;
        const select_responsavel = document.getElementById("responsavel_internacao");
        select_responsavel.innerHTML = "<option value=''>Selecione o responsável...</option>";

        listar_pessoa.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_pessoa;
            opt.text = item.nome_pessoa;

            // IMPORTANTE: Gravar os dados na option
            opt.dataset.nome = item.nome_pessoa || '';
            opt.dataset.cpfCnpj = item.cpf_cnpj_pessoa || '';
            opt.dataset.rg = item.rg_pessoa || '';
            opt.dataset.nascimento = item.data_nascimento_pessoa || '';
            opt.dataset.telefone = item.telefone_pessoa || '';
            opt.dataset.parentesco = item.grau_parentesco_pessoa || '';

            select_responsavel.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}



async function SelecionarModalidadeinternacao() {
    const dadosEnviar = {
        endpoint: API_DATALHAR_MODALIDADE_INTERNACAO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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

        const listar_pessoa = objDados.result;
        const select_responsavel = document.getElementById("modalidade_internacao");
        select_responsavel.innerHTML = "<option value=''>Selecione a modalidade de internação...</option>";

        listar_pessoa.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;


            select_responsavel.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function SelecionarMotivoGatilhointernacao() {
    const dadosEnviar = {
        endpoint: API_DATALHAR_MOTIVO_ENTRADA_GATILHO_INTERNACAO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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

        const listar_pessoa = objDados.result;
        const select_responsavel = document.getElementById("motivo_gatilho_entrada_internacao");
        select_responsavel.innerHTML = "<option value=''>Selecione o motivo / gatilho para a internação...</option>";

        listar_pessoa.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;


            select_responsavel.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}


async function SelecionarOrigemEncaminhamentointernacao() {
    const dadosEnviar = {
        endpoint: API_DATALHAR_ORIGEM_ENCAMINHAMENTO_INTERNACAO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_INTERNACAO(), {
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

        const listar_pessoa = objDados.result;
        const select_responsavel = document.getElementById("origem_encaminhamento_internacao");
        select_responsavel.innerHTML = "<option value=''>Selecione a origem do encaminhamento para a internação...</option>";

        listar_pessoa.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_responsavel.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}