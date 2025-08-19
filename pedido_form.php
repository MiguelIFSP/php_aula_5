<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monte Seu Sanduíche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj69FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <?php
    $pagina_atual_sanduiche = 'pedido';
    include 'menu_sanduiche.php';
    ?>
    <div class="container mt-4">
        <h1>MONTE SEU SANDUÍCHE</h1>
        <form action="processa_pedido.php" method="post">
            <div class="mb-3">
                <h2>Onde você vai comer?</h2>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="local_levar" name="local" value="Levar" checked>
                    <label class="form-check-label" for="local_levar">Levar</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="local_comer" name="local" value="Comer no local">
                    <label class="form-check-label" for="local_comer">Comer no local</label>
                </div>
            </div>

            <div class="mb-3">
                <h2>Selecione o tipo de pão:</h2>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="pf" name="pao" value="Pão Francês" required>
                    <label class="form-check-label" for="pf">Pão francês</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="pp" name="pao" value="Pão Puma">
                    <label class="form-check-label" for="pp">Pão puma</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="ph" name="pao" value="Pão de Hambúrguer">
                    <label class="form-check-label" for="ph">Pão de hambúrguer</label>
                </div>
            </div>

            <div class="mb-3">
                <h2>Selecione o tipo de proteína:</h2>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="c" name="proteina" value="Carne" required>
                    <label class="form-check-label" for="c">Carne</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="f" name="proteina" value="Frango">
                    <label class="form-check-label" for="f">Frango</label>
                </div>
            </div>

            <div class="mb-3">
                <h2>Selecione o tipo de queijo:</h2>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="qc" name="queijo" value="Cheddar" required>
                    <label class="form-check-label" for="qc">Cheddar</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="qp" name="queijo" value="Prato">
                    <label class="form-check-label" for="qp">Prato</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="qa" name="queijo" value="Queijo Azul">
                    <label class="form-check-label" for="qa">Queijo Azul</label>
                </div>
            </div>
            
            <div class="mb-3">
                <h2>Selecione os vegetais (múltipla seleção):</h2>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="v_alface" name="vegetais[]" value="Alface">
                    <label class="form-check-label" for="v_alface">Alface</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="v_tomate" name="vegetais[]" value="Tomate">
                    <label class="form-check-label" for="v_tomate">Tomate</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="v_cebola" name="vegetais[]" value="Cebola">
                    <label class="form-check-label" for="v_cebola">Cebola</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="v_picles" name="vegetais[]" value="Picles">
                    <label class="form-check-label" for="v_picles">Picles</label>
                </div>
            </div>

            <div class="mb-3">
                <h2>Selecione os molhos (múltipla seleção):</h2>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="mk" name="molhos[]" value="Ketchup">
                    <label class="form-check-label" for="mk">Ketchup</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="mm" name="molhos[]" value="Maionese">
                    <label class="form-check-label" for="mm">Maionese</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="mmu" name="molhos[]" value="Mostarda">
                    <label class="form-check-label" for="mmu">Mostarda</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="mbbq" name="molhos[]" value="Barbecue">
                    <label class="form-check-label" for="mbbq">Barbecue</label>
                </div>
            </div>

            <div class="mb-3">
                <h2>Forma de pagamento:</h2>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="pag-pix" name="pagamento" value="Pix" required>
                    <label class="form-check-label" for="pag-pix">Pix</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="pag-cartao" name="pagamento" value="Cartão">
                    <label class="form-check-label" for="pag-cartao">Cartão</label>
                </div>
            </div>

            <button type="submit" class="btn btn-success">Finalizar Pedido</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>