<?php
// Iniciar a sessão
session_start();
	$path = 'goodies/header.php';		
	if (  file_exists($path) ){
	   require_once($path);				
	}
	else{
	   echo 'Internal server error: please try again later (Code: 8).';
	   die();		
	}
if (!isset($_SESSION['username']) || $_SESSION['type'] !== 'admin') {
    // Redirecionar para a página de login se não for administrador
    header('Location: loginForm.php');
    exit();
}
$conn = new mysqli('localhost', 'karen', 'cm', 'trabalho');
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Determina a ação: listar, editar, atualizar ou apagar
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';

// Função para listar produtos
function listarProdutos($conn) {
    $sql = "SELECT id_produto, nome, preco, quantidade, companhia, image FROM produtos";
    $result = $conn->query($sql);

    echo '<head>';
    echo '<link rel="stylesheet" href="produtogerir.css">';
    echo '</head>';
    echo "<h1>Gerir Produtos</h1>";

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Nome</th><th>Preço</th><th>Quantidade</th><th>Companhia</th><th>Imagem</th><th>Ações</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_produto'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
            echo "<td>€ " . number_format($row['preco'], 2, ',', '.') . "</td>";
            echo "<td>" . $row['quantidade'] . "</td>";
            echo "<td>" . htmlspecialchars($row['companhia']) . "</td>";
            echo "<td><img src='images/" . htmlspecialchars($row['image']) . "' alt='Imagem do Produto'></td>";
            echo "<td>
                <a href='?acao=editar&id=" . $row['id_produto'] . "'>Editar</a> 
                <a href='?acao=apagar&id=" . $row['id_produto'] . "' class='delete' onclick='return confirm(\"Tem certeza que deseja apagar este produto?\")'>Apagar</a>
            </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhum produto encontrado.</p>";
    }
}

// Função para exibir o formulário de criação/edição
function exibirFormulario($produto = null) {
    $id = $produto ? $produto['id_produto'] : '';
    $nome = $produto ? htmlspecialchars($produto['nome']) : '';
    $preco = $produto ? htmlspecialchars($produto['preco']) : '';
    $companhia = $produto ? htmlspecialchars($produto['companhia']) : '';
    $quantidade = $produto ? htmlspecialchars($produto['quantidade']) : '';
    $imagem = $produto ? htmlspecialchars($produto['image']) : '';

    $acao = $produto ? "atualizar&id=$id" : "criar";

    echo "<h1>" . ($produto ? "Editar Produto" : "Adicionar Produto") . "</h1>";
    echo "<form method='POST' action='?acao=$acao' enctype='multipart/form-data'>
        <label for='nome'>Nome:</label>
        <input type='text' id='nome' name='nome' value='$nome' required>

        <label for='preco'>Preço:</label>
        <input type='number' id='preco' name='preco' step='0.01' value='$preco' required>

        <label for='companhia'>Companhia:</label>
        <input type='text' id='companhia' name='companhia' value='$companhia'>

        <label for='quantidade'>Quantidade:</label>
        <input type='number' id='quantidade' name='quantidade' value='$quantidade' required>

        <label for='imagem'>Imagem:</label>
        <input type='file' id='imagem' name='imagem'>";
    
    if ($imagem) {
        echo "<p>Imagem Atual:</p>";
        echo "<img src='images/$imagem' alt='Imagem do Produto' width='100'>";
    }
    
    echo "<button type='submit'>Salvar</button>
    </form>";
    echo "<a href='?'>Cancelar</a>";
}

// Função para guardar ou atualizar um produto
function salvarProduto($conn, $id = null) {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $companhia = $_POST['companhia'];
    $quantidade = $_POST['quantidade'];
    $imagem = '';

    // Upload da imagem
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = time() . "_" . basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], "images/$imagem");
    }

    if ($id) {
        // Atualizar produto
        $sql = "UPDATE produtos SET 
                    nome = '$nome', 
                    preco = '$preco', 
                    companhia = '$companhia', 
                    quantidade = '$quantidade'" . 
                    ($imagem ? ", image = '$imagem'" : "") . 
                " WHERE id_produto = $id";
    } else {
        // Criar novo produto
        $sql = "INSERT INTO produtos (nome, preco, companhia, quantidade, image) 
                VALUES ('$nome', '$preco', '$companhia', '$quantidade', '$imagem')";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: ?"); // Redireciona para a listagem
    } else {
        echo "<p>Erro: " . $conn->error . "</p>";
    }
}

// Função para apagar produto
function apagarProduto($conn, $id) {
    $sql = "DELETE FROM produtos WHERE id_produto = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: ?"); // Redireciona para a listagem
    } else {
        echo "<p>Erro ao apagar produto: " . $conn->error . "</p>";
    }
}

// Processa a ação
if ($acao == 'listar') {
    listarProdutos($conn);
} elseif ($acao == 'criar') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        salvarProduto($conn);
    } else {
        exibirFormulario();
    }
} elseif ($acao == 'editar') {
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM produtos WHERE id_produto = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $produto = $result->fetch_assoc();
        exibirFormulario($produto);
    } else {
        echo "<p>Produto não encontrado.</p>";
    }
} elseif ($acao == 'atualizar') {
    $id = (int)$_GET['id'];
    salvarProduto($conn, $id);
} elseif ($acao == 'apagar') {
    $id = (int)$_GET['id'];
    apagarProduto($conn, $id);
}



?>