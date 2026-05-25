<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Тест лайков</title>
    <style>
        .post__likes {
            display: inline-block;
            background-color: rgba(34, 34, 34, 0.05);
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .post__likes:hover {
            background-color: rgba(34, 34, 34, 0.1);
        }
        
        .post__likes img {
            width: 16px;
            height: 16px;
            vertical-align: middle;
            margin-right: 6px;
        }
        
        .post__likes span {
            font-size: 15px;
        }
        
        .post__likes.liked {
            background-color: rgba(255, 48, 64, 0.1);
        }
        
        .post__likes.liked span {
            color: #ff3040;
        }
    </style>
</head>
<body>
    <div style="padding: 50px;">
        <div class="post__likes" onclick="this.classList.toggle('liked')">
            <img src="likes1.png" alt="Лайк">
            <span>124</span>
        </div>
        <p>Нажмите на блок выше - фон должен измениться</p>
    </div>
</body>
</html>