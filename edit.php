<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;

    if ($name === '') {
        $error = 'Name required';
    } else {
        $stmt = $mysqli->prepare("UPDATE products SET name = ?, price = ?, quantity = ? WHERE id = ?");
        if (!$stmt) {
            die('Prepare failed: ' . $mysqli->error);
        }
        $stmt->bind_param("sdii", $name, $price, $quantity, $id);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: index.php');
            exit;
        } else {
            die('Update failed: ' . $stmt->error);
        }
    }
}

// fetch existing
$stmt = $mysqli->prepare("SELECT id, name, price, quantity FROM products WHERE id = ?");
if (!$stmt) {
    die('Prepare failed: ' . $mysqli->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();

if (!$product) {
    die('Product not found');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Product</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2>Edit product</h2>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input required name="name" type="text" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Price</label>
        <input required name="price" type="number" step="0.01" class="form-control" value="<?php echo htmlspecialchars($product['price']); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Quantity</label>
        <input required name="quantity" type="number" class="form-control" value="<?php echo htmlspecialchars($product['quantity']); ?>">
      </div>
      <button class="btn btn-primary" type="submit">Save</button>
      <a class="btn btn-secondary" href="index.php">Cancel</a>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
