<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Форма</title>
</head>
<body>

<?php
// Проверяем, отправлена ли форма
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ПОЛУЧАЕМ данные из формы
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    // ВЫВОДИМ данные на страницу
    echo "<h2>Вы отправили:</h2>";
    echo "<p><strong>Имя:</strong> " . $name . "</p>";
    echo "<p><strong>Email:</strong> " . $email . "</p>";
    echo "<p><strong>Сообщение:</strong> " . $message . "</p>";
    
    echo "<hr>";
    echo "<a href=''>Назад к форме</a>";
}
?>

<!-- HTML ФОРМА -->
<h2>Форма отправки</h2>
<form method="POST">
    <p>Имя: <input type="text" name="name" required></p>
    <p>Email: <input type="email" name="email" required></p>
    <p>Сообщение: <textarea name="message" rows="4" required></textarea></p>
    <button type="submit">Отправить</button>
</form>

</body>
</html>