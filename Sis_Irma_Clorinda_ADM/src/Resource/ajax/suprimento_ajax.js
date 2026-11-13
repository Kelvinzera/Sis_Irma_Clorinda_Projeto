
//-------- ALIMENTO

async function CadastrarAlimento(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_ALIMENTO,

            nome_alimento: PegarValor("nome_alimento"),
            valor_referencia_alimento: transformarEmInteiro(PegarValor("valor_referencia")),
            id_categoria_alimento: PegarValor("id_categoria_alimento"),
            id_und_medida_alimento: transformarEmInteiro(PegarValor("id_und_medida")),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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
                CarregarAlimento();
                LimparCamposFormulario("formAlimento");
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function CarregarAlimento() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_ALIMENTO,

        id_categoria_alimento: ID_CATEGORIA_ALIMENTO,
        id_und_medida_alimento: ID_UND_MED_ALIMENTO
    };

    //console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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
            RenderizarTabelaAlimento(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }

}

async function AlterarAlimento(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_ALIMENTO,

            alterar_nome_alimento: PegarValor("alterar_nome_alimento"),

        
            alterar_valor_referencia: transformarEmInteiro(PegarValor("alterar_valor_referencia_alimento")),

            alterar_id_categoria_alimento: PegarValor("alterar_categoria_alimento"),
            alterar_id_und_medida_alimento: transformarEmInteiro(PegarValor("alterar_und_medida_alimento")),

            id_alimento: PegarValor("id_alterar_alimento")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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
                FecharModal("alterar_alimento");
                CarregarAlimento();
                Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
                console.error()
            }

        } catch (error) {
            Mensagem(error.message, COR_MSG_ERRO);
        } finally {
            RemoverLoad();
        }
    }
}

async function ExcluirAlimento() {


    const dadosEnviar = {
        endpoint: API_EXCLUIR_ALIMENTO,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_alimento: parseInt(document.getElementById("id_excluir_alimento").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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
            FecharModal("excluir_alimento");
            CarregarAlimento();
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            if (objDados.result == -8) {
                Mensagem("Não é possível excluir este registro pois ele possui itens vinculados.", COR_MSG_ATENCAO);
            } else {
                Mensagem(MSG_ERRO, COR_MSG_ERRO)
            }
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        RemoverLoad();
    }
}

async function FiltrarAlimento() {
    let nomeAlimento = document.getElementById("filtrar_alimento").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeAlimento.trim() === "") {
        CarregarAlimento();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeAlimento.length < 2) {
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_ALIMENTO,

        nome_alimento: PegarValor("filtrar_alimento")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
            method: "post",
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(dadosEnviar)
        });

        if (!response.ok)
            throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();

        console.log(objDados);

        if (objDados == NAO_AUTORIZADO) {
            Sair();
            return;
        }

        if (objDados.result) {
            RenderizarTabelaAlimento(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaAlimento(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

///--------------Suporte ao cadastro

async function VerificarNomeAlimento(form) {
    
    const campoInputNome = form ==='alterar_nome_alimento' ? "alterar_nome_alimento" : "nome_alimento";
    const campoBotao = form ==='formAltAlimento' ? "btn_alterar_alimento" : "btn_salvar_alimento";

    const inputNome = document.getElementById(campoInputNome);
    const btnCentroCustos = document.getElementById(campoBotao);

    const nomeDigitado = inputNome.value.trim();

    // Regra 1: menos de 3 caracteres -> bloqueia e avisa
    if (nomeDigitado.length < 3) {
        inputNome.classList.remove("is-valid");
        inputNome.classList.add("is-invalid");
        btnCentroCustos.setAttribute("disabled", "true");
        
        Mensagem("O nome precisa ter mais de 3 caracteres.", COR_MSG_ATENCAO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_VERIFICAR_NOME_ALIMENTO,
        nome_alimento: nomeDigitado,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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

        const flagEncontrado = objDados.result.nome;

        validarNome(flagEncontrado, campoInputNome, campoBotao)

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}

async function CarregarCategoriaAlimento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CATEGORIA_ALIMENTO,

        id_categoria_alimento: ID_CATEGORIA_ALIMENTO,
    }

    try {
        Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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

        const listar_categoria_alimento = objDados.result;

        const select_categoria_alimento = document.getElementById("id_categoria_alimento");
        select_categoria_alimento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_categoria_alimento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_categoria_alimento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarCategoriaAlimento(id_categoria_alimento) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_CATEGORIA_ALIMENTO,

        id_categoria_alimento: ID_CATEGORIA_ALIMENTO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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

        console.log(objDados)

        const listar_categoria_alimento = objDados.result;

        const select_categoria_alimento = document.getElementById("alterar_categoria_alimento");
        select_categoria_alimento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_categoria_alimento.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_categoria_alimento && item.id_dominio_item == id_categoria_alimento) {
                opt.selected = true;
            }

            select_categoria_alimento.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarUndMedidaAlimento() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_MED_ALIMENTO,

        id_und_medida_alimento: ID_UND_MED_ALIMENTO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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

        const listar_categoria_alimento = objDados.result;

        const select_categoria_alimento = document.getElementById("id_und_medida");
        select_categoria_alimento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_categoria_alimento.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_categoria_alimento.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarUndMedidaAlimento(id_und_medida) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_MED_ALIMENTO,

        id_und_medida_alimento: ID_UND_MED_ALIMENTO,
    }

    console.log(dadosEnviar)
    console.log(id_und_medida)

    try {
        Load();
        const response = await fetch(BASE_URL_API_SUPRIMENTO(), {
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

        console.log(objDados)

        const listar_und_medida_alimento = objDados.result;

        const select_und_medida_alimento = document.getElementById("alterar_und_medida_alimento");
        select_und_medida_alimento.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_und_medida_alimento.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_und_medida && item.id_dominio_item == id_und_medida) {
                opt.selected = true;
            }

            select_und_medida_alimento.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

