<?php
define("HOST", "mysql.fatecss.com.br");
define("USUARIO", "fatecss11");
define("SENHA", "BynqedHikr");
define("BANCO", "fatecss11");

$mysqli = new mysqli(HOST, USUARIO, SENHA, BANCO);

$mysqli->set_charset("utf8");

if(!$mysqli->connect_errno){

}else{
        echo "Erro";
}
?>