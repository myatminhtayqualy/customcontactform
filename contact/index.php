<?php
$errors = $errors ?? [];
$data = $data ?? [];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Contact Us</title>
    <link rel="stylesheet" href="/customform/assets/css/style.css">
</head>
<body>
<div class="container">
    <form method="post" action="send.php" enctype="multipart/form-data" class="card form-card">
        <h1>Contact Us</h1>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <label>Name <input type="text" name="name" value="<?= htmlspecialchars($data['name'] ?? '') ?>" required></label>

        <label>Email <input type="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>" required></label>

        <label>Date of Birth <input type="date" name="dob" value="<?= htmlspecialchars($data['dob'] ?? '') ?>"></label>

        <label>Address <textarea name="address"><?= htmlspecialchars($data['address'] ?? '') ?></textarea></label>

        <label>Photo / Document (pdf, jpg, png)
            <input type="file" name="photo" accept=".pdf,image/png,image/jpeg">
        </label>

        <label>Any question <textarea name="question"><?= htmlspecialchars($data['question'] ?? '') ?></textarea></label>

        <div class="form-actions">
            <button type="submit" class="btn">Send</button>
        </div>

    </form>
</div>
</body>
</html>
