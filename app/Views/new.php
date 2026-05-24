<?php
/** @var array $todos */
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, user-scalable=yes">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <title>Todo App</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/css/style.css">
</head>
<body>

<h1>Todo App</h1>

<div>
    <h2>新規追加</h2>
    <input type="text" name="title" id="title">
    <textarea name="description" placeholder="説明" id="description"></textarea>
    <select name="priority" id="priority">
        <option value="low">Low</option>
        <option value="middle">Middle</option>
        <option value="high">High</option>
    </select>
    <input type="text" name="tags" id="tags" placeholder="db, study">

    <button type="button" id="add_button">追加</button>
</div>



</body>
</html>

<script type="module">
    import * as todoApi from '<?= BASE_PATH ?>/js/pages/new/todoApi.js';

    document.getElementById('add_button').addEventListener('click', () => {
        todoApi.store();
    });
</script>