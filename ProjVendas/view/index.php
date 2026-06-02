<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistemas de Venda</title>
</head>
<body>
    <div class="forms">
    <form action="vender" method="post">
            <select name="clasInd" required>
                <option value="Carro" <?php if(($tbVenda->Automovel ?? '')=='Carro') echo 'selected'; ?>>Carro</option>
                <option value="Caminhão" <?php if(($tbVenda->Automovel ?? '')=='Caminhão') echo 'selected'; ?>>Caminhão</option>
            </select>
    </form>
    </div>
</body>
</html>
