<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        }
        .features {
            background: white;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .features h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .features ul {
            list-style: none;
        }
        .features li {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
            font-size: 15px;
        }
        .features li:last-child {
            border-bottom: none;
        }
        .features li::before {
            content: "✓ ";
            color: #667eea;
            font-weight: bold;
            margin-right: 10px;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px 20px;
            margin-top: 25px;
            border-radius: 0 8px 8px 0;
        }
        .info-box p {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }
        .info-box strong {
            color: #333;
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
        </div>
    </div>
</body>
</html>
