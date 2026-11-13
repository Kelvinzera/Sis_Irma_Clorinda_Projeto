
//-------- INVENTARIO

async function CadastrarInventario(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_CADASTRAR_INVENTARIO,

            nome_inventario: PegarValor("nome_item_geral"),
            und_medida_id_inventario: PegarValor("und_medida_id_item_geral"),
            valor_referencia_inventario: transformarEmInteiro(PegarValor("valor_ref_item_geral")),
            descricao_inventario: PegarValor("descricao_item_geral"),
            qtd_inventario: transformarEmInteiro(PegarValor("qtd_item_geral")),
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_INVENTARIO(), {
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
                CarregarInventario();
                LimparCamposFormulario("form_item_geral");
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

async function CarregarInventario() {
    const dadosEnviar = {
        endpoint: API_CARREGAR_INVENTARIO,

        und_medida_id_inventario: ID_UND_MED_INVENTARIO
    };

    //console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_INVENTARIO(), {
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
            RenderizarTabelaInventario(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);
    } finally {
        //RemoverLoad();
    }

}

async function AlterarInventario(formID) {
    if (NotificarCampos(formID)) {

        const dadosEnviar = {
            endpoint: API_ALTERAR_INVENTARIO,

            alterar_nome_inventario: PegarValor("alterar_nome_item_geral"),
            alterar_und_medida_id_inventario: PegarValor("alterar_und_medida_id_item_geral"),
            alterar_valor_referencia_inventario: transformarEmInteiro(PegarValor("alterar_valor_referencia_item_geral")),
            alterar_descricao_inventario: PegarValor("alterar_descricao_item_geral"),
            alterar_qtd_inventario: transformarEmInteiro(PegarValor("alterar_qtd_item_geral")),

            id_inventario: PegarValor("id_alterar_item_geral")
        };

        console.log(dadosEnviar)

        try {
            Load();
            const response = await fetch(BASE_URL_API_INVENTARIO(), {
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
                FecharModal("alterar_inventario");
                CarregarInventario();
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

async function ExcluirInventario() {


    const dadosEnviar = {
        endpoint: API_EXCLUIR_INVENTARIO,

        /*esse processo abaixo é para que o valor vá como inteiro para a API, 
        e não como uma strig, por causa das "aspas".*/
        id_inventario: parseInt(document.getElementById("id_excluir_item_geral").value),
    };

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_INVENTARIO(), {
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
            FecharModal("excluir_inventario");
            CarregarInventario();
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

async function FiltrarInventario() {
    let nomeInventario = document.getElementById("filtrar_item_geral").value;

    // 1. SE O CAMPO ESTIVER VAZIO: Volta ao estado original
    if (nomeInventario.trim() === "") {
        CarregarInventario();
        return; // Para a execução aqui
    }

    // 2. REGRA DE NEGÓCIO: Só pesquisa no banco se tiver 2 ou mais letras
    // (Isso evita que a tabela fique vazia enquanto o usuário digita a primeira letra)
    if (nomeInventario.length < 2) {
        CarregarInventario()
        return;
    }

    const dadosEnviar = {
        endpoint: API_FILTRAR_INVENTARIO,

        nome_inventario: PegarValor("filtrar_item_geral")
    }

    console.log(dadosEnviar)

    try {
        //Load();
        const response = await fetch(BASE_URL_API_INVENTARIO(), {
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
            RenderizarTabelaInventario(objDados.result);
            //Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO)
        } else {
            Mensagem(MSG_ERRO, COR_MSG_ERRO)
            RenderizarTabelaInventario(objDados.result);
        }

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        //RemoverLoad();
    }
}



///--------------Suporte ao cadastro


async function CarregarUndMedidaInventario() {
    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_MED_INVENTARIO,

        und_medida_id_inventario: ID_UND_MED_INVENTARIO,
    }

    console.log(dadosEnviar)

    try {
        Load();
        const response = await fetch(BASE_URL_API_INVENTARIO(), {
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

        const listar_inventario = objDados.result;

        const select_inventario = document.getElementById("und_medida_id_item_geral");
        select_inventario.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_inventario.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            select_inventario.appendChild(opt);
        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function CarregarAlterarUndMedidaInventario(id_und_medida) {
    const dadosEnviar = {
        endpoint: API_DETALHAR_UND_MED_INVENTARIO,

        und_medida_id_inventario: ID_UND_MED_INVENTARIO,
    }

    console.log(dadosEnviar)
    console.log(id_und_medida)

    try {
        Load();
        const response = await fetch(BASE_URL_API_INVENTARIO(), {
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

        const listar_und_medida_inventario = objDados.result;

        const select_und_medida_inventario = document.getElementById("alterar_und_medida_id_item_geral");
        select_und_medida_inventario.innerHTML = "<option value=''>Selecione</option>";

        // Preenche o select e guarda a descrição como atributo
        listar_und_medida_inventario.forEach((item) => {
            const opt = document.createElement('option');

            opt.value = item.id_dominio_item;
            opt.text = item.valor_dominio_item;

            if (id_und_medida && item.id_dominio_item == id_und_medida) {
                opt.selected = true;
            }

            select_und_medida_inventario.appendChild(opt);

        });

    } catch (error) {
        Mensagem(error.message, COR_MSG_ERRO);

    } finally {
        RemoverLoad();
    }
}

async function VerificarNomeInventario(form) {

    const campoInputNome = form === 'formAltInventario' ? "alterar_nome_item_geral" : "nome_item_geral";
    const campoBotao = form === 'formAltInventario' ? "btn_alterar_item_geral" : "btn_salvar_item_geral";

    const inputNome = document.getElementById(campoInputNome);
    const btnInventario = document.getElementById(campoBotao);

    const nomeDigitado = inputNome.value.trim();

    // Regra 1: menos de 3 caracteres -> bloqueia e avisa
    if (nomeDigitado.length < 3) {
        inputNome.classList.remove("is-valid");
        inputNome.classList.add("is-invalid");
        btnInventario.setAttribute("disabled", "true");

        Mensagem("O nome precisa ter mais de 3 caracteres.", COR_MSG_ATENCAO);
        return;
    }

    const dadosEnviar = {
        endpoint: API_VERIFICAR_NOME_INVENTARIO,
        nome_inventario: nomeDigitado,
    }

    try {
        //Load();
        const response = await fetch(BASE_URL_API_INVENTARIO(), {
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

