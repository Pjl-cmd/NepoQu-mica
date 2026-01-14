<?php

//Parametros para conexão
$servername = "localhost"; //Nome do servidor
$username = "root"; //Nome do usuário
$password = ""; //Senha
$database = "nepoquimica"; //Banco de Dados

try
{
  //Cria a conexao PDO
  $conexao = new PDO("mysql:host=$servername;port=3307;dbname=$database;charset=utf8", $username, $password);
  $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){ echo "Conexão falhou: ".$e->getMessage(); }

?>