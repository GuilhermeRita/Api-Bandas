<?php

    $arq = "bandas_rock_anos_70.txt";
    header('Content-Type: application/json'); 

    if(file_exists($arq)){
      $dados = explode("\r\n", file_get_contents($arq));
        $j=json_encode($dados);
        echo $j;
    }
    else {
        echo json_encode(array("mensagem" => "Erro, nao encontrei o arquivo")); 
    }
?>