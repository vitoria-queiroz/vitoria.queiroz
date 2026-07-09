<?php
define("HOST", "");
define("USUARIO", "");
define("SENHA", "");
define("BANCO", "");

$mysqli = new mysqli(HOST, USUARIO, SENHA, BANCO);

$mysqli->set_charset("utf8");

if(!$mysqli->connect_errno){

}else{
        echo "Erro";
}
?>
