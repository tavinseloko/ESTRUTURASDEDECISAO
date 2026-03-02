<?php
$USUARIO = readline("Digite o nome do usuário: ");
$SENHA = readline("Digite a senha: ");
$IDADE = readline("Digite a idade: ");

   if ($USUARIO == "admin" && $SENHA == "1234"){
    echo "Bem-vindo, $USUARIO!";
} else if ($USUARIO != "admin" ){
     echo "Usuário inválido";
}else if ($SENHA != "1234"){
      echo "senha inválidos";
}else{
   echo "Usuário e a senha inválidos";
}  

switch ($IDADE){
  case 18:
   echo "Maior de idade!\n";
   break;
  case 17:
   echo "Menor de idade!\n";
   break;
  default:
   echo "Idade não reconhecida!\n";
   break;
}