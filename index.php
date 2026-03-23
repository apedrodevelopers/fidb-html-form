<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Formulário HTML</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="radio"],
        input[type="checkbox"] {
            width: auto;
        }

        .inline {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        button {
            background: #007BFF;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>Formulário HTML</h1>

        <form action="processar.php" method="POST" >

            <!-- TEXT -->
            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" placeholder="Digite seu nome">
            </div>

            <!-- EMAIL -->
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@exemplo.com">
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha">
            </div>

            <!-- NUMBER -->
            <div class="form-group">
                <label>Idade</label>
                <input type="number" name="idade" min="1" max="120">
            </div>

            <!-- TELEFONE -->
            <div class="form-group">
                <label>Telefone</label>
                <input type="tel" name="telefone" placeholder="+244 900 000 000">
            </div>

            <!-- URL -->
            <div class="form-group">
                <label>Website</label>
                <input type="url" name="site">
            </div>

            <!-- DATA -->
            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="nascimento">
            </div>

            <!-- DATA E HORA -->
            <div class="form-group">
                <label>Data e Hora</label>
                <input type="datetime-local" name="datahora">
            </div>

            <!-- TEMPO -->
            <div class="form-group">
                <label>Hora</label>
                <input type="time" name="hora">
            </div>

            <!-- COR -->
            <div class="form-group">
                <label>Cor favorita</label>
                <input type="color" name="cor">
            </div>

            <!-- RANGE -->
            <div class="form-group">
                <label>Nível de satisfação</label>
                <input type="range" name="satisfacao" min="0" max="10">
            </div>

            <!-- SELECT -->
            <div class="form-group">
                <label>País</label>
                <select name="pais">
                    <option value="">Selecione</option>
                    <option>Angola</option>
                    <option>Portugal</option>
                    <option>Brasil</option>
                    <option>Moçambique</option>
                </select>
            </div>

            <!-- RADIO -->
            <div class="form-group">
                <label>Gênero</label>

                <div class="inline">
                    <input type="radio" name="genero" value="masculino"> Masculino
                    <input type="radio" name="genero" value="feminino"> Feminino
                    <input type="radio" name="genero" value="outro"> Outro
                </div>

            </div>

            <!-- CHECKBOX -->
            <div class="form-group">
                <label>Interesses</label>

                <div class="inline">
                    <input type="checkbox" name="interesses[]" value="programacao"> Programação
                    <input type="checkbox" name="interesses[]" value="design"> Design
                    <input type="checkbox" name="interesses[]" value="negocios"> Negócios
                </div>

            </div>

            <!-- FILE -->
            <div class="form-group">
                <label>Enviar Arquivo</label>
                <input type="file" name="arquivo">
            </div>

            <!-- TEXTAREA -->
            <div class="form-group">
                <label>Mensagem</label>
                <textarea name="mensagem" rows="4"></textarea>
            </div>

            <!-- DATALIST -->
            <div class="form-group">
                <label>Escolha um navegador</label>

                <input list="navegadores" name="navegador">

                <datalist id="navegadores">
                    <option value="Chrome">
                    <option value="Firefox">
                    <option value="Edge">
                    <option value="Safari">
                </datalist>

            </div>

            <!-- BOTÕES -->

            <div class="form-group inline">

                <button type="submit">Enviar</button>

                <button type="reset">Limpar</button>

            </div>

        </form>

    </div>

</body>

</html>