<?php
require_once 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Prepara a instrução SQL para selecionar o carro pelo ID
    $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    $carro = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$carro) {
        echo "Carro não encontrado.";
        exit;
    }
} else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $year = (int)($_POST['year'] ?? 0);
    $color = $_POST['color'] ?? '';
    $price = (float)($_POST['price'] ?? 0);

    $stmt = $pdo->prepare("UPDATE cars SET brand=?, model=?, year=?, color=?, price=? WHERE id=?");
    $stmt->execute([$brand, $model, $year, $color, $price, $id]);

    // Mensagem simples (preservando estilo direto do professor)
    echo "Carro atualizado com sucesso! <a href='index.php'>Voltar</a>";
    exit;
}
?>

<?php if ($_SERVER['REQUEST_METHOD'] == 'GET'): ?>
<form method="POST">
    Marca: <input type="text" name="brand" value="<?php echo htmlspecialchars($carro['brand']); ?>"><br>
    Modelo: <input type="text" name="model" value="<?php echo htmlspecialchars($carro['model']); ?>"><br>
    Ano: <input type="number" name="year" value="<?php echo htmlspecialchars($carro['year']); ?>"><br>
    Cor: <input type="text" name="color" value="<?php echo htmlspecialchars($carro['color']); ?>"><br>
    Preço: <input type="text" name="price" value="<?php echo htmlspecialchars(number_format($carro['price'], 2, '.', '')); ?>"><br>

    <input type="submit" value="Atualizar">
    <a href="index.php">Cancelar</a>
</form>
<?php endif; ?>