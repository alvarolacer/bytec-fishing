<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="roleta.css" />
</head>
<body>
    <?php
        $nome = $_POST['nome'];
        $email = $_POST['email'];

        // Salva os dados no dados.txt
        file_put_contents("dados.txt", "Nome: $nome | Email: $email\n", FILE_APPEND);
        echo "Dados enviados com sucesso!"
?>

</body>
</html>
