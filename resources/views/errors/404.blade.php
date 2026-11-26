
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Không tìm thấy trang</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        .error-container {
            width: 100%;
            max-width: 500px;
            padding: 45px 25px;
            text-align: center;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        .error-code {
            margin: 0;
            color: #e74c3c;
            font-size: 90px;
            font-weight: 700;
        }

        h2 {
            margin: 15px 0;
            font-size: 24px;
        }

        p {
            color: #777;
            line-height: 1.6;
        }

        .btn-home {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            color: #fff;
            background: #3498db;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-home:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <main class="error-container">
        <h1 class="error-code">404</h1>
        <h2>Không tìm thấy trang</h2>
        <p>Trang bạn đang truy cập không tồn tại hoặc đã được di chuyển.</p>
        <a href="/" class="btn-home">Về trang chủ</a>
    </main>
</body>
</html>
