<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tasks</title>
</head>
<body>
    <h1>Tasks</h1>

    <ul>
        <?php foreach ($tasks as $task): ?>
            <li>• <?= esc($task['id']) ?> <?= esc($task['description']) ?></li>
        <?php endforeach; ?>
    </ul>

</body>
</html>

