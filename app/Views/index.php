<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, user-scalable=yes">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <title>Todo App</title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/css/index.css">
</head>
<body>

<h1>Todo App</h1>
<a href="<?= BASE_PATH ?>/new">新規追加</a>

<section class="search_section">
    <div class="search_window">
        <input type="text" name="keyword" id="keyword" placeholder="キーワード">
        <button id="clear">✖️</button>
    </div>
    <div class="button_container">
        <button type="button" id="search_button">検索</button>
    </div>
</section>

<section class="data_section">
    <table>
        <thead>
            <tr>
                <th>title</th>
                <th>description</th>
                <th>tags</th>
                <th>rank</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="table_body"></tbody>
    </table>
</section>


</body>
</html>

<script type="module">
    import * as todoApi from '<?= BASE_PATH ?>/js/pages/index/todoApi.js';
    import * as showData from '<?= BASE_PATH ?>/js/pages/index/showData.js';

    const todos = await todoApi.getAll();
    showData.showData(todos);

    document.getElementById('search_button').addEventListener('click', async() => {
        const keyword = document.getElementById('keyword').value;
        const todos = await todoApi.search(keyword);
        showData.showData(todos);
    }); 

    document.getElementById('clear').addEventListener('click', async () => {
        const todos = await todoApi.getAll();
        showData.showData(todos);
    }); 
</script>