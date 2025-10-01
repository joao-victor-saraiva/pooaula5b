<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../model/inserircliente.php" method="POST">
        Nome:<br/>
        <input type="text" name="cxnome"><br/>
        E-mail:<br/>
        <input type="text" name="cxemail"><br/>
        Idade:<br/>
        <input type="num" name="cxidade"><br/>
        Salario:<br/>
        <input type="num" name="cxsalario"><br/>
        Pensão:<br/>
        <input type="num" name="cxpensao"><br/>
        <input type="submit" value="Gravar"/>
    </form>
</body>
</html>