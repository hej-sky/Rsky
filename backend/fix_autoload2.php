<?php
$file = 'vendor/composer/autoload_psr4.php';
$content = file_get_contents($file);

$newMappings = [
    'app\\modules\\advert\\model\\' => '$baseDir . \'/modules/advert/backend/model/\'',
    'app\\modules\\friendlink\\model\\' => '$baseDir . \'/modules/friendlink/backend/model/\'',
    'app\\modules\\guestbook\\model\\' => '$baseDir . \'/modules/guestbook/backend/model/\'',
    'app\\modules\\tag\\model\\' => '$baseDir . \'/modules/tag/backend/model/\'',
    'app\\modules\\wechat\\model\\' => '$baseDir . \'/modules/wechat/backend/model/\'',
    'app\\modules\\page\\model\\' => '$baseDir . \'/modules/page/backend/model/\'',
    'app\\modules\\codegen\\model\\' => '$baseDir . \'/modules/codegen/backend/model/\'',
    'app\\modules\\customapi\\model\\' => '$baseDir . \'/modules/customapi/backend/model/\'',
    'app\\modules\\miniapp\\model\\' => '$baseDir . \'/modules/miniapp/backend/model/\'',
    'app\\modules\\order\\model\\' => '$baseDir . \'/modules/order/backend/model/\'',
];

foreach ($newMappings as $namespace => $path) {
    $escaped = str_replace('\\', '\\\\', $namespace);
    if (strpos($content, "'{$escaped}' => array") === false) {
        $insert = "    '{$namespace}' => array({$path}),\n";
        $content = str_replace("'app\\\\modules\\\\content\\\\model\\\\' => array(\$baseDir . '/modules/content/model'),", 
            "'app\\\\modules\\\\content\\\\model\\\\' => array(\$baseDir . '/modules/content/model'),\n" . $insert, $content);
    }
}

file_put_contents($file, $content);
echo "Done\n";
