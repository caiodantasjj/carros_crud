 
<?php
require_once 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $color = trim($_POST['color'] ?? '');
    $price = (float)($_POST['price'] ?? 0);

    if ($brand === '') $errors[] = 'Informe a marca.';
    if ($model === '') $errors[] = 'Informe o modelo.';
    if ($year <= 1900) $errors[] = 'Informe um ano válido.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO cars (brand, model, year, color, price) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$brand, $model, $year, $color, $price]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Novo Carro</title>
  <style>
    body{font-family: Arial, sans-serif; max-width:700px;margin:30px auto;padding:0 15px;}
    label{display:block;margin-top:10px;}
    input[type="text"], input[type="number"]{width:100%;padding:8px;margin-top:4px;box-sizing:border-box;}
    .actions{margin-top:12px;}
    .error{color:#b00020;}
    a.button{display:inline-block;padding:8px 12px;background:#6c757d;color:#fff;text-decoration:none;border-radius:4px;}
    button.btn{padding:8px 12px;border:none;background:#28a745;color:#fff;border-radius:4px;}
  </style>
</head>
<body>
  <h1>Adicionar Carro</h1>

  <?php if(!empty($errors)): ?>
    <div class="error">
      <ul>
        <?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST">
    <label>Marca
      <input type="text" name="brand" value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>">
    </label>

    <label>Modelo
      <input type="text" name="model" value="<?php echo htmlspecialchars($_POST['model'] ?? ''); ?>">
    </label>

    <label>Ano
      <input type="number" name="year" min="1900" max="2100" value="<?php echo htmlspecialchars($_POST['year'] ?? date('Y')); ?>">
    </label>

    <label>Cor
      <input type="text" name="color" value="<?php echo htmlspecialchars($_POST['color'] ?? ''); ?>">
    </label>

    <label>Preço (ex: 45000.00)
      <input type="text" name="price" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
    </label>

    <div class="actions">
      <button class="btn" type="submit">Salvar</button>
      <a class="button" href="index.php">Voltar</a>
    </div>
  </form>
</body>
</html>