<?php
require_once 'config.php';

// Добавление новой книги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    if ($title !== '' && $author !== '') {
        $stmt = $pdo->prepare("INSERT INTO books (title, author, taken_by) VALUES (?, ?, NULL)");
        $stmt->execute([$title, $author]);
    }
    header("Location: index.php");
    exit;
}

// Выдача книги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['take_book'])) {
    $id = (int)$_POST['id'];
    $taken_by = trim($_POST['taken_by']);
    if ($taken_by !== '') {
        $stmt = $pdo->prepare("UPDATE books SET taken_by = ? WHERE id = ?");
        $stmt->execute([$taken_by, $id]);
    }
    header("Location: index.php");
    exit;
}

// Возврат книги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_book'])) {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare("UPDATE books SET taken_by = NULL WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

// Получаем все книги
$books = $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Библиотека</title>
    <link href="bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">📚 Библиотека</h2>

    <form method="POST" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-5">
            <input type="text" name="title" class="form-control" placeholder="Название" required>
        </div>
        <div class="col-md-5">
            <input type="text" name="author" class="form-control" placeholder="Автор" required>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" name="add_book" class="btn btn-primary">Добавить</button>
        </div>
    </form>

    <div class="bg-white rounded shadow-sm overflow-hidden">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td>
                            <?php if ($book['taken_by']): ?>
                                <span class="badge bg-danger">У <?= htmlspecialchars($book['taken_by']) ?></span>
                            <?php else: ?>
                                <span class="badge bg-success">Свободна</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($book['taken_by']): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                    <button type="submit" name="return_book" class="btn btn-outline-secondary btn-sm">Вернуть</button>
                                </form>
                            <?php else: ?>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                    <input type="text" name="taken_by" class="form-control form-control-sm" placeholder="Кто взял" required>
                                    <button type="submit" name="take_book" class="btn btn-outline-primary btn-sm">Выдать</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
