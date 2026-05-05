<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Announcements</title>

<style>
    
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #0d2b45;
}

.container {
    max-width: 820px;
    margin: 30px auto;
    border: 3px solid #00aaff;
    background-color: #f5f5f5;
    border-radius: 6px;
    overflow: hidden;
}

.header {
    background-color: #0d2b45;
    color: white;
    padding: 12px 18px;
    display: flex;
    justify-content: space-between;
}

.nav a {
    color: white;
    margin-left: 15px;
    text-decoration: none;
    font-size: 14px;
}

.content {
    padding: 25px;
}

h2 {
    margin-bottom: 20px;
}

.card {
    background-color: #3f537a;
    color: white;
    padding: 15px 18px;
    border-radius: 10px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card.large {
    margin-bottom: 20px;
}

.row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.card.small {
    flex: 1;
    min-height: 90px;
}

.btn {
    background-color: #dcdcdc;
    height: 14px;
    width: 130px;
    border-radius: 10px;
    margin-top: 12px;
}

.alert {
    position: absolute;
    top: 10px;
    right: 15px;
    color: red;
    font-weight: bold;
}
/* HOVER EFFECT */
.card {
    transition: 0.3s;
    cursor: pointer;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
@media (max-width: 600px) {
    .row {
        flex-direction: column;
    }
}

/* DARK MODE */
.dark {
    background-color: #111;
    color: white;
}
</style>
</head>

<body>

<div class="container">
    <div class="header">
        <div>Announcement</div>
        <div class="nav">
            <a href="#">Home</a>
            <a href="#">Post</a>
            <a href="#">Explore</a>
            <a href="#">Notification</a>
            <a href="#">About App</a>
        </div>
    </div>

    <div class="content">
        <h2>School Announcements</h2>

        <?php
        $smallBuffer = [];

        foreach ($announcements as $item) {

            if ($item['type'] === 'large') {
                ?>
                <div class="card large">
                    <?= $item['title']; ?>
                    <?php if (!empty($item['alert'])): ?>
                        <span class="alert">!!!</span>
                    <?php endif; ?>
                    <div class="btn"></div>
                </div>
                <?php
            } else {
                $smallBuffer[] = $item;

                if (count($smallBuffer) === 2) {
                    ?>
                    <div class="row">
                        <?php foreach ($smallBuffer as $small): ?>
                            <div class="card small">
                                <?= $small['title']; ?>
                                <div class="btn"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php
                    $smallBuffer = [];
                }
            }
        }
        ?>
        
    </div>
</div>

</body>
</html>