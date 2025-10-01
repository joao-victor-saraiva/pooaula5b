<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
        include_once "../control/dados.php"
    ?>
</head>
<body>
    <h1>Aula de Dados com PHP</h1>
    <?php
        $d = new Dados;
        $d->setNome($_POST["cxnome"]);
        $d->setEmail($_POST["cxemail"]);
        $d->setIdade($_POST["cxidade"]);
        $d->setSalario($_POST["cxsalario"]);
        $d->setPensao($_POST["cxpensao"]);

        echo "Nome: " .$d->getNome() . "<br>";
        echo "E-mail: " .$d->getEmail() . "<br>";
        echo "Idade: " .$d->getIdade() . "<br>";
        echo "Salario: " .$d->getSalario() . "<br>";
        echo "Pensao: " .$d->getPensao() . "<br>";
        echo "Liquido: ".($d->getSalario()* (1 - $d->getPensao()/100) ). "<br>";

    ?>
</body>
</html>