<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Միացնում ենք Blog.php ֆայլը
$file_path = dirname(__FILE__) . '/Blog.php';

if (file_exists($file_path)) {
    require_once $file_path;
} else {
    die("Սխալ։ Չկարողացա գտնել Blog.php ֆայլը $file_path հասցեում");
}

// 2. Ստուգում ենք կլասի առկայությունը
if (!class_exists('Blog')) {
    die("Սխալ։ Blog կլասը սահմանված չէ Blog.php ֆայլի մեջ");
}

$blog = new Blog();
$error = "";

// 3. Լոգինի և Գրանցման մշակում
if (isset($_POST['login'])) {
    if (!$blog->login($_POST['user'], $_POST['pass'])) {
        $error = "Սխալ մուտքանուն կամ գաղտնաբառ";
    }
}

if (isset($_POST['register'])) {
    $blog->register($_POST['user'], $_POST['pass']);
}

// 4. Նորությունների ստացում
$allNews = $blog->getNews();
?>

<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <title>Իմ Բլոգը</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; text-align: center; margin: 0; }
        .header-news { background: #333; color: white; padding: 20px; margin-bottom: 20px; }
        .container { width: 50%; margin: 20px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 90%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        .btn { background: #28a745; color: white; border: none; padding: 12px 25px; cursor: pointer; border-radius: 5px; font-size: 16px; transition: 0.3s; }
        .btn:hover { background: #218838; }
        .news-box { text-align: left; border-bottom: 1px solid #eee; padding: 15px 0; }
        .news-box h4 { margin: 0 0 10px 0; color: #333; }
        .error-msg { color: #d9534f; font-weight: bold; margin-bottom: 10px; }
        hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
        a { color: #d9534f; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="header-news">
    <h1>Վերջին նորությունները</h1>
    <?php if ($allNews && $allNews->num_rows == 0): ?>
        <p>Նոր նորություններ չկան</p>
    <?php endif; ?>
</div>

<div class="container">
    <?php if (!isset($_SESSION['user_id'])): ?>
        <div id="login-form">
            <h2>Մուտք</h2>
            <?php if ($error) echo "<p class='error-msg'>$error</p>"; ?>
            <form method="post">
                <input type="text" name="user" placeholder="Մուտքանուն" required><br>
                <input type="password" name="pass" placeholder="Գաղտնաբառ" required><br>
                <button type="submit" name="login" class="btn">Մուտք</button>
            </form>
            <hr>
            <p>Չունե՞ք հաշիվ: <br><br>
            <button onclick="document.getElementById('reg-form').style.display='block'; this.parentElement.style.display='none'" class="btn" style="background:#007bff">Ստեղծել նոր հաշիվ</button>
            </p>
        </div>

        <div id="reg-form" style="display:none;">
            <h2>Գրանցում</h2>
            <form method="post">
                <input type="text" name="user" placeholder="Ընտրեք մուտքանուն" required><br>
                <input type="password" name="pass" placeholder="Ընտրեք գաղտնաբառ" required><br>
                <button type="submit" name="register" class="btn" style="background:#007bff">Գրանցվել</button>
            </form>
            <br>
            <a href="#" onclick="location.reload()">Վերադառնալ մուտքի էջ</a>
        </div>

    <?php else: ?>
        <div class="user-panel">
            <h3>Բարև, <?php echo htmlspecialchars($_SESSION['username']); ?>! | <a href="logout.php">Ելք</a></h3>
            <form method="post" action="add_post.php">
                <input type="text" name="title" placeholder="Նորության վերնագիրը" required><br>
                <textarea name="content" placeholder="Ի՞նչ է տեղի ունեցել..." rows="5" required></textarea><br>
                <button type="submit" name="add" class="btn">Հրապարակել</button>
            </form>
        </div>
    <?php endif; ?>

    <hr>
    <h2>Բլոգի լրահոս</h2>
    <?php if ($allNews): ?>
        <?php while($row = $allNews->fetch_assoc()): ?>
            <div class="news-box">
                <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                <small style="color: #888;">
                    Հեղինակ՝ <strong><?php echo htmlspecialchars($row['username']); ?></strong> | 
                    Ամսաթիվ՝ <?php echo date('d.m.Y H:i', strtotime($row['created_at'])); ?>
                </small>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

</body>
</html>