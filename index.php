<?php
// DB接続
$host = "localhost";
$dbname = "test";
$user = "root";
$pass = "2324";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB接続失敗: " . $e->getMessage());
}

// ボタンが押されたらカウント更新
if (isset($_POST['click'])) {
    $stmt = $pdo->prepare("UPDATE good SET count = count + 1 WHERE id = 1");
    $stmt->execute();
}

// 現在のカウント取得
$stmt = $pdo->query("SELECT count FROM good WHERE id = 1");
$count = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>テスト</title>
    <link rel="stylesheet" href="./index.css">
    <script>
    function clickButton() {
        fetch('', { method: 'POST', body: new FormData(document.getElementById('clickForm')) })
        .then(response => response.text())
        .then(count => {
            document.getElementById('count').innerText = count;
        });
    }

    window.onload = () => clickButton();
    </script>
</head>

<body>
    <div class="gazou">
    </div>

    <nav class="my-parts">
        <ul>
            <li><a href="./index.html">マイホーム</a></li>
            <li><a href="./vote/vote.html">投票</a></li>
            <li><a href="./a.html">グループ情報</a></li>
            <li><a href="#">訪ねる</a></li>
        </ul>
    </nav>

    <h1>クリック回数: <span id="count"><?php echo $count; ?></span></h1>
    <form id="clickForm" method="post">
        <button type="button" onclick="clickButton()" name="click" value="1">クリック！</button>
    </form>
</body>

</html>