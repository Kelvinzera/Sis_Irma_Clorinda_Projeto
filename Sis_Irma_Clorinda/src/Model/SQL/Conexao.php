<?php

namespace Src\Model\SQL;

use PDO;
use Src\VO\LogErroVO;

//* Configurações do site

define('HOST', 'localhost'); //IP
define('USER', 'root'); //Usuário
define('PASS', null); //Senha
define('DB', 'der_irma_clorinda'); //Banco

//* Conexão.class TIPO [Conexão]
//* Descrição: Estabelece conexões com o banco usando SingleTon
/** @copyright  (c) year, WMBarros*/

class Conexao extends LogErroVO
{

  /** @var PDO */

  private static $Connect;

  private static function Conectar()
  {
    try {
      // Verifica se a conexão não existe
      if (self::$Connect == null) :
        $dsn = 'mysql:host=' . HOST . ';dbname=' . DB;
        self::$Connect = new \PDO($dsn, USER, PASS, null);
      endif;
    } catch (\PDOException $e) {
      echo $e->getMessage();
    }

    //* Seta os atributos para que seja retornado as excessões do banco
    self::$Connect->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

    return self::$Connect;
  }

//GRAVAR LOG DE ERRO//
  public static function gravarErroLog($vo)
  {
    //cria a variável que guardará o nome do arquivo e seu caminho
    $arquivo = PATH .'Model/logs/log_erro.txt';

    //verifica se NÃO EXISTE O ARQUIVO
    if(!file_exists($arquivo)){
      //cria o arquivo
      $arquivo = fopen($arquivo, 'w');//"w" é palavra reservada. Ver manual "php.net/manual/pt_BR/function.fopen.php"
    }else {
      //tenho que abri-lo e manter o cursor no final da escrita
      $arquivo = fopen($arquivo, 'a+');//"a+" é palavra reservada. Ver manual "php.net/manual/pt_BR/function.fopen.php"
    }

    //cria uma variável para poder escrever no arquivo
    $msg = '..........................................' .PHP_EOL;
    $msg.= 'Data do erro: ' . $vo->getDataErro() .PHP_EOL;
    $msg.= 'Hora erro: ' . $vo->getHoraErro() .PHP_EOL;
    $msg.= 'Código logado: ' . $vo->getCodLogado() .PHP_EOL;
    $msg.= 'Função do erro: ' . $vo->getFuncaoErro() .PHP_EOL;
    $msg.= 'Erro técnico: ' . $vo->getErroTecnico();

    //Escreve o erro no arquivo ABERTO
    fwrite($arquivo, $msg);
    //Fecha o arquivo
    fclose($arquivo);
  }

  public static function retornarConexao()
  {
    return self::Conectar();
  }
}
