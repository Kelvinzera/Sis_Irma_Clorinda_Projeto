<?php

namespace Src\_Public;

use DateTime;

class Util
{

  //função que será chamada para verificar sessões abertas de usuarios logados
  //esse valor será guardado quando o usuário estiver logado
  /*a melhor forma de guardar a sessão iniciada, é por session, que guarda o código logado no 
  servidor, que usa um cokie em hash no server. Quando dá sessão expirada, o cod log é limpo no server*/
  public static function IniciarSessao()
  {
    if (!isset($_SESSION))
      session_start();
  }


  public static function CriarSessao(int $id, string $nome): void
  {
    //por ser uma função estática, não utiliza o 'this', e sim o 'self';
    // IMPORTANTE ****** VOID: NEM SEMPRE UMA FUNÇÃO PRECISA RETORNAR ALGO. AS VZS ELA SÓ PRECISA SER INICIADA/CRIADA.
    self::IniciarSessao();
    $_SESSION['cod'] = $id;
    $_SESSION['nome'] = $nome;
  }

  public static function Deslogar()
  {

    //para limpar a sessão iniciada, é necessário 'inicia-lá' kkkkkFk
    //faz sentido a redundância;
    //********MAS A SEQUÊNCIA É ESSA E ESSES ELEMENTOS SÃO FUNDAMENTAIS********
    self::IniciarSessao();
    unset($_SESSION['cod']);
    unset($_SESSION['nome']);
    self::ChamarPagina('http://localhost/ControleOS/src/View/acesso/login');
  }


  public static function VerificarLogado()
  {
    self::IniciarSessao();
    //Util::MostrarDadosArray($_SESSION['cod'])
    if (!isset($_SESSION['cod']) || empty($_SESSION['cod']))
      self::ChamarPagina('http://localhost/ControleOS/src/View/acesso/login');
  }

  public static function CodigoLogado()
  {
    //quando precisar retornar o código logado, eu retorno a sessão iniciada
    //self::IniciarSessao();
    return 1;
    //return $_SESSION['cod'];
  }


  public static function NomeLogado(): string
  {
    //quando precisar retornar o nome logado, eu retorno a sessão iniciada
    self::IniciarSessao();
    return $_SESSION['nome'];
  }


  public static function MostrarDadosArray($arr)
  {
    echo '<prep>';
    print_r($arr);
    echo '</pre>';
    exit;
  }


  private static function SetarFusoHorario()
  {
    date_default_timezone_set('America/Sao_Paulo');
  }


  public static function DataAtual()
  {
    //por ser uma função estática, não utiliza o 'this', e sim o 'self';
    self::SetarFusoHorario();
    return date('Y-m-d');
  }


  public static function DataAtualBr()
  {
    //por ser uma função estática, não utiliza o 'this', e sim o 'self';
    self::SetarFusoHorario();
    return date('d-m-Y');
  }


  public static function HoraAtual()
  {
    //por ser uma função estática, não utiliza o 'this', e sim o 'self';
    self::SetarFusoHorario();
    return date('H-i');
  }


  public static function DataHoraAtual()
  {
    //por ser uma função estática, não utiliza o 'this', e sim o 'self';
    self::SetarFusoHorario();
    return date('Y-m-d H-i');
  }

  //formato aceito pelo banco
  public static function DataHoraAtualBanco()
  {
    self::SetarFusoHorario();
    return date('Y-m-d H:i:s');
  }

  public static function ChamarPagina($pag)
  {
    header("location: $pag.php");
    exit;
  }

  //* Limpar máscaras

  public static function TirarCaracteresEspeciais($palavra)
  {
    $especiais = array(
      ".",
      ",",
      ";",
      "!",
      "@",
      "#",
      "%",
      "¨",
      "*",
      "(",
      ")",
      "+",
      "-",
      "=",
      "§",
      "$",
      "|",
      "\\",
      ":",
      "/",
      "<",
      ">",
      "?",
      "{",
      "}",
      "[",
      "]",
      "&",
      "'",
      '"',
      "´",
      "`",
      "?",
      '“',
      '”',
      '$',
      "'",
      "'",
      ' '
    );

    $palavra = str_replace($especiais, '', trim($palavra));
    return $palavra;
  }

  public static function RemoverTags($palavra)
  {
    $palavra = strip_tags($palavra);
    return $palavra;
  }

  public static function TratarDadosGeral($palavra)
  {
    $especiais = array(
      ".",
      ",",
      ";",
      "!",
      "@",
      "#",
      "%",
      "¨",
      "*",
      "(",
      ")",
      "+",
      "-",
      "=",
      "§",
      "$",
      "|",
      "\\",
      ":",
      "/",
      "<",
      ">",
      "?",
      "{",
      "}",
      "[",
      "]",
      "&",
      "'",
      '"',
      "´",
      "`",
      "?",
      '“',
      '”',
      '$',
      "'",
      "'",
      ' '
    );
    $palavra = strip_tags($palavra);
    $palavra = str_replace($especiais, '', trim($palavra));
    return $palavra;
  }


  public static function MostrarSituacao(int $sit)
  {
    $situacao = '';

    switch ($sit) {
      case SITUACAO_ATIVO:
        $situacao = 'ATIVO';
        break;

      case SITUACAO_INATIVO:
        $situacao = 'INATIVO';
        break;

      case SITUACAO_DESCARTADO:
        $situacao = 'DESCARTADO';
        break;
    }

    return $situacao;
  }


  public static function CalcularDatasHorarioIrregular(string $inicio, string $fim, array $horarios): array
  {
    sort($horarios);

    $datas = [];

    $dia = new DateTime($inicio);
    $ultimo = new DateTime($fim);

    while ($dia <= $ultimo) {
      foreach ($horarios as $hora) {
        $dt = new DateTime($dia->format('Y-m-d') . ' ' . $hora);
        $datas[] = $dt;
      }
      $dia->modify('+1 day');
    }

    return $datas;
  }


  //---- suporte ao CadastrarReceitaItemAprazamentoCTRL sobre volume em periodo
  public static function CalcularFimVolumeEmPeriodo(string $data, string $hora, int $minutos): DateTime
  {
    return (new DateTime("$data $hora"))->modify("+{$minutos} minutes");
  }


  public static function MostrarTipoUsuario(int $tipo)
  {
    $nome_tipo = '';

    switch ($tipo) {
      case ITEM_TIPO_USUARIO_ADM:
        $nome_tipo = "ADMINISTRADOR";
        break;
    }

    return $nome_tipo;
  }


  public static function CriptografarSenha($senha): string
  {
    return password_hash($senha, PASSWORD_DEFAULT);
  }


  public static function VerificarSenha($senha_digitada, $senha_hash): bool
  {
    return password_verify($senha_digitada, $senha_hash);
  }


  //-----------JWT------------//


  // Função auxiliar para Base64URL
  private static function base64url_encode($data)
  {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
  }

  // Função auxiliar para decodificar Base64URL
  private static function base64url_decode($data)
  {
    return base64_decode(strtr($data, '-_', '+/'));
  }

  //RETIRAR COMENTÁRIOS

  public static function CreateTokenAuthentication(array $dados_user)
  {
    $header = [
      //escolha devido a segurança entre urls
      'typ' => 'JWT',
      //256 bits
      'alg' => 'HS256'
    ];

    $payload = $dados_user;

    //conversão para ficar em string (json)
    $header = json_encode($header);
    $payload = json_encode($payload);

    //conversão para criptografar
    $header = base64_encode($header);
    $payload = base64_encode($payload);

    //$header = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');
    //$payload = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');

    //assinatura do metódo
    $sign = hash_hmac(
      //nome da crip
      "sha256",
      //conteudo (já codificado em base64url)
      $header . '.' . $payload,
      //constante SECRET no fixos.php
      SECRET,
      //binary
      true
    );

    $sign = base64_encode($sign);
    //$sign = rtrim(strtr(base64_encode($sign), '+/', '-_'), '=');

    //Token que vai para o naegador
    //o pulo do gato é o sign, que produz uma validação única da informação
    $token = $header . '.' . $payload . '.' . $sign;

    return $token;
  }



  public static function AuthenticationTokenAccess()
  {

    /*
    echo '<pre>';
    print_r(apache_request_headers());
    echo '</pre>';
    */

    //recupera todo o cabeçalho da requisição
    $http_header = apache_request_headers();
    //Se n for nulo
    if (
      $http_header['Authorization'] != null && str_contains($http_header['Authorization'], '.')
    ):

      //quebra o bearer(autenticação do token)
      //bearer (portador): um conceito de autenticação -> pesquisar mais
      $bearer = explode(' ', $http_header['Authorization']);
      $token = explode('.', $bearer[1]);

      //quebrando os valores e jogando EM SEUS SIGNIFICADOS
      $header = $token[0];
      $payload = $token[1];
      $sign = $token[2];

      //Faz a criptografia novamente para ver se bate com a chave
      $valid = hash_hmac(
        "sha256",
        $header . '.' . $payload,
        SECRET,
        true
      );

      $valid = base64_encode($valid);

      if ($valid === $sign)
        return true;

      else
        return false;

    endif;
    return false;
  }
}
