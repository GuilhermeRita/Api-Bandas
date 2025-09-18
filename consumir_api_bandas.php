<?php

    $url = "http://localhost/bandas/apibandas.php";

    $dados = file_get_contents($url);
    if($dados !=null){
        $v = json_decode($dados,true);
        foreach($v as $linha){
            echo "Banda: {$linha}</br>";
        }
    }else {
        echo "Dados não encontrados";
    }

?>