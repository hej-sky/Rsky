<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'PingFang SC', 'Microsoft YaHei', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .header {
            background: white;
            border-radius: 12px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        .badge {
            display: inline-block;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 15px;
        }
        h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 15px;
        }
        .description {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto;
        }
        .features {
            background: white;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .features h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }
        .features ul {
            list-style: none;
        }
        .features li {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
            font-size: 15px;
            display: flex;
            align-items: center;
        }
        .features li:last-child {
            border-bottom: none;
        }
        .features li::before {
            content: "✦";
            color: #1e3c72;
            font-size: 18px;
            margin-right: 15px;
        }
        .info-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 20px 25px;
            margin-top: 25px;
            border-radius: 8px;
            text-align: center;
        }
        .info-box p {
            color: #555;
            font-size: 14px;
            margin: 8px 0;
        }
        .info-box strong {
            color: #1e3c72;
        }
        .nav-links {
            margin-top: 20px;
            text-align: center;
        }
        .nav-links a {
            display: inline-block;
            margin: 5px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: transform 0.2s;
        }
        .nav-links a:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="badge"><?php echo $module; ?></span>
            <h1><?php echo $title; ?></h1>
            <p class="description"><?php echo $description; ?></p>
        </div>
        
        <div class="features">
            <h2>功能特点</h2>
            <ul>
                <?php foreach ($features as $feature): ?>
                <li><?php echo $feature; ?></li>
                <?php endforeach; ?>
            </ul>
            
            <div class="info-box">
                <p><strong>访问时间：</strong><?php echo $time; ?></p>
                <p><strong>模块类型：</strong><?php echo $module; ?></p>
            </div>
            
            <div class="nav-links">
                <a href="/">返回首页</a>
                <a href="/app/">APP 应用</a>
                <a href="/page/">CDN 页面</a>
            </div>
        </div>
    </div>
</body>
</html>
