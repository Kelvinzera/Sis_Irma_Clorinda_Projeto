<?php

namespace Src\Controller;

use Src\_Public\Util;
use Src\_Public\Email;
use Src\Model\UsuarioMODEL;
use Src\VO\UsuarioVO;


class UsuarioCTRL extends Util
{
    private $model;

    public function __construct()
    {
        $this->model = new UsuarioMODEL;
    }



    //ele repete essa função na aula 38 porém foi inserido a linha "$vo->getCodLogado($vo->getId())"
    public function AlterarSenhaCTRL(UsuarioVO $vo, bool $tem_sessao = false)
    {
        if (empty($vo->getId()) || empty($vo->getSenhaUsuario()))
            return 0;

        //vou setar a senha com minha Util, passando o que ele digitou, que está na vo getSenha
        $vo->setSenhaUsuario(Util::CriptografarSenha($vo->getSenhaUsuario()));

        $vo->setCodLogado($tem_sessao ? Util::CodigoLogado() : $vo->getId());

        $vo->setFuncaoErro(ALTERAR_SENHA_USUARIO);


        return $this->model->AlterarSenhaMODEL($vo);
    }


    public function ValidarLoginCTRL($login, $senha)
    {
        // 1° VERIFICAÇÃO: INFORMAÇÕES VAZIAS
        if (empty($login) || empty($senha))
            return 0;

        $usuario = $this->model->ValidarLoginMODEL($login, SITUACAO_ATIVO);

        // 2° VERIFICAÇÃO: LOGIN não encontrado
        if (empty($usuario))
            return -7;

        // 3° VERIFICAÇÃO: 
        if (!Util::VerificarSenha($senha, $usuario['senha_usuario']))
            return -7;

        //$this->model->CadastrarLog($usuario['id']);
        $this->model->RegistrarLogAcesso($usuario['id']);

        Util::CriarSessao($usuario['id'], $usuario['nome_usuario']);

        Util::ChamarPagina('http://localhost/ControleOs/src/view/adm/inicial_adm');

        return 1;
    }


    public function ValidarLoginApiCTRL(string $login, string $senha)
    {
        if (empty($login) || empty($senha))
            return 0;

        $usuario = $this->model->ValidarLoginMODEL($login, SITUACAO_ATIVO);

        //LOGIN não encontrado
        if (empty($usuario))
            return -7;

        if (!Util::VerificarSenha($senha, $usuario['senha_usuario']))
            return -7;

        $this->model->RegistrarLogAcesso($usuario['id_usuario']);
        $dados_usuario =
            [
                'cod_user' => $usuario['id_usuario'],
                'nome' => $usuario['nome_usuario'],
            ];

        $token = Util::CreateTokenAuthentication($dados_usuario);
        return $token;
    }


    public function VerificarEmailDuplicadoCTRL($email): bool
    {
        return $this->model->VerificarEmailDuplicadoMODEL($email);
    }


    //aqui vou tratar a função para pegar a sessão que está ativa, se houver
    public function AlterarStatusUsuarioCTRL(UsuarioVO $vo)
    {
        //setando as propriedades de grava erro
        $vo->setFuncaoErro(CADASTRAR_USUARIO);
        $vo->setStatusUsuario($vo->getStatusUsuario() == SITUACAO_ATIVO ? SITUACAO_INATIVO : SITUACAO_ATIVO);
        return $this->model->AlterarStatusMODEL($vo);
    }

    //
    public function CadastrarUsuarioCTRL(UsuarioVO $vo)
    {
        //var_dump($vo);
        //valida as propriedades comuns entre todos os tipos de usuario
        if (
            empty($vo->getNomeUsuario()) || empty($vo->getTipoUsuarioIdUsuario()) || empty($vo->getEmailUsuario() ||
                empty($vo->getCpfCnpjUsuario()) || empty($vo->getTelefoneUsuario()) || empty($vo->getRua()) ||
                empty($vo->getBairro()) || empty($vo->getCEP()) || empty($vo->getCidade()) ||
                empty($vo->getEstado()))
        )
            return -1;


        //AQUILO QUE A TELA NÃO FORNECE
        //Setando o status
        $vo->setStatusUsuario(SITUACAO_ATIVO);

        //Setando a senha criptografada, sendo o cpf a senha
        $vo->setSenhaUsuario(Util::CriptografarSenha($vo->getCpfCnpjUsuario()));

        //Setando as prpopriedades de gravar erro
        $vo->setFuncaoErro(CADASTRAR_USUARIO);
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->CadastrarUsuarioMODEL($vo);
    }

    /* setando $tem_sessao = true, valor por um parametro, 
    eu não preciso necessariamente passar um parametro na função.
    se houver um segundo parametro, ele sobrescreve o true, ficando como falso.*/
    public function AlterarUsuarioCTRL(UsuarioVO $vo)
    {
        //valida as propriedades comuns entre todos os tipos de usuario
        if (
            empty($vo->getNomeUsuario()) || empty($vo->getEmailUsuario()) || empty($vo->getCpfCnpjUsuario()) ||
            empty($vo->getTelefoneUsuario()) || empty($vo->getRua()) || empty($vo->getBairro()) ||
            empty($vo->getCEP()) || empty($vo->getCidade()) || empty($vo->getEstado())
        ) {
            return 0;
        }

        $vo->setFuncaoErro(ALTERAR_USUARIO);
        //setCodLogado funciona somente para o ADM, a principio
        /*é o adm que tem sessão, tem, então pega codlogado. Se for api, será setado
        o setId do usuário logado. Não será iniciado por uma sessão, mas sim pelo codigo logado da API
        enviado pelo getId */
        $vo->setCodLogado(Util::CodigoLogado());

        return $this->model->AlterarUsuarioMODEL($vo);
    }

    public function FiltrarUsuarioCTRL($nome): array
    {
        return $this->model->FiltrarUsuarioMODEL($nome);
    }


    //Será usada como função tb do API
    public function DetalharUsuarioCTRL(UsuarioVO $vo): array|int|bool
    {
        if ($vo->getId() == '' || $vo->getId() <= 0)
            return 0;

        return $this->model->DetalharUsuarioMODEL($vo);
    }

    public function DetalharTipoUsuarioCTRL(UsuarioVO $vo)
    {
        if (empty($vo->getTipoUsuarioIdUsuario()))
            return 0;

        return $this->model->DetalharTipoUsuarioMODEL($vo);
    }

    /* de inicio, o nome da função seria 'BuscarSenhaCTRL', 
    onde o nome é igual para MODEL. 
    Porém, na CTRL decidiu colocar VerificarSenhaCTRL 
    por fazer mais sentido pela finalidade da função */
    public function VerificarSenhaCTRL(int $id, string $senha_digitada): int
    {
        //dados vai guardar essa pesquisa ->BuscarSenhaMODEL($id)
        $dados = $this->model->BuscarSenhaMODEL($id);

        if (empty($dados))

            return -1;

        else {
            $senha_hash = $dados['senha_usuario'];
            $ret = Util::VerificarSenha($senha_digitada, $senha_hash);

            return $ret ? 1 : -1;
        }
    }


    // --- recuperação de senha por email

    public function SolicitarRecuperacaoCTRL(UsuarioVO $vo)
    {
        // 1. Valida se o e-mail foi preenchido
        if (empty($vo->getEmailUsuario())) {
            return -1;
        }

        // 2. Busca no banco através do Model (retorna o array direto do usuário)
        $dadosUsuario = $this->model->BuscarLoginUsuarioMODEL($vo);

        // Se o array vier vazio ou não tiver o id_usuario, o e-mail não existe no banco
        if (empty($dadosUsuario) || !isset($dadosUsuario['id_usuario'])) {
            return -2; // E-mail não encontrado
        }

        // 3. Gera o token e a data de expiração (1 hora)
        $token = bin2hex(random_bytes(32));
        $expiracao = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // 4. Alimenta o objeto UsuarioVO com os dados exatos do banco
        $vo->setId((int)$dadosUsuario['id_usuario']);
        $vo->setNomeUsuario($dadosUsuario['nome_usuario']);
        $vo->setTokenRecuperacaoUsuario($token);
        $vo->setTokenExpiracaoUsuario($expiracao);

        // 5. Salva o token no banco de dados
        $salvou = $this->model->SalvarTokenRecuperacaoMODEL($vo);

        if (!$salvou) {
            return -3; // Falha ao gravar no banco
        }

        // 6. Dispara o e-mail via Mailtrap/PHPMailer
        $enviado = Email::EnviarEmailRecuperacao(
            $vo->getEmailUsuario(),
            $vo->getNomeUsuario(),
            $vo->getTokenRecuperacaoUsuario()
        );

        return ($enviado === true) ? 1 : $enviado;
    }

    // Método para validar o Token da URL ao carregar a página
    public function ValidarTokenCTRL(UsuarioVO $vo)
    {
        // Valida se o token está preenchido no VO
        if (empty($vo->getTokenRecuperacaoUsuario())) {
            return false;
        }

        // Busca o usuário no banco enviando o VO
        $usuarioVO = $this->model->ValidarTokenMODEL($vo);

        // Retorna o objeto VO preenchido se encontrar, ou false se o token for inválido/expirado
        return $usuarioVO ? $usuarioVO : false;
    }


    // Método para redefinir a nova senha no banco
    public function RedefinirSenhaCTRL(UsuarioVO $vo)
    {
        // 1. Valida se as senhas foram preenchidas
        if (empty($vo->getSenhaUsuario()) || empty($vo->getRepSenhaUsuario())) {
            return -1; // Campos obrigatórios
        }

        // 2. Valida se as senhas batem
        if ($vo->getSenhaUsuario() !== $vo->getRepSenhaUsuario()) {
            return -2; // Senhas não conferem
        }

        // 3. Valida se o token não chegou vazio
        if (empty($vo->getTokenRecuperacaoUsuario())) {
            return -3; // Token inválido
        }

        // 4. Revalida o token no banco (Igual fizemos no ValidarToken)
        $dadosUsuario = $this->model->ValidarTokenMODEL($vo);

        if (empty($dadosUsuario) || !isset($dadosUsuario['id_usuario'])) {
            return -4; // Token expirado ou não existe
        }

        // 5. Alimenta o $vo original com o ID do banco e o HASH da nova senha
        $vo->setId((int)$dadosUsuario['id_usuario']);

        // Criptografa a senha antes de mandar pro banco!
        $hashSenha = password_hash($vo->getSenhaUsuario(), PASSWORD_DEFAULT);
        $vo->setSenhaUsuario($hashSenha);

        // 6. Vai no banco, atualiza a senha e ANULA o token
        $salvou = $this->model->RedefinirSenhaMODEL($vo);

        if (!$salvou) {
            return -5; // Falha ao gravar no banco
        }

        return 1; // Sucesso absoluto!
    }
}
