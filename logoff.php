<?php 

    session_start();

    /*
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    //remover indices do array de sessão
    //unset() para remover o indice apenas se existir 
    unset($_SESSION["x"]);

    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>"; 
    
    //destruir a variavel de sessão
    //session_destroy() será destruida
    session_destroy();
    //forçar um redirecionamento

    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>"; 
    */

    session_destroy();
    header("Location: index.php");
?>