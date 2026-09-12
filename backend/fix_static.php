<?php
$file = 'vendor/composer/autoload_static.php';
$content = file_get_contents($file);

$newMappings = array(
    'app\\modules\\advert\\model\\' => '__DIR__ . \'/../..\' . \'/modules/advert/backend/model/',
    'app\\modules\\friendlink\\model\\' => '__DIR__ . \'/../..\' . \'/modules/friendlink/backend/model/',
    'app\\modules\\guestbook\\model\\' => '__DIR__ . \'/../..\' . \'/modules/guestbook/backend/model/',
    'app\\modules\\tag\\model\\' => '__DIR__ . \'/../..\' . \'/modules/tag/backend/model/',
    'app\\modules\\wechat\\model\\' => '__DIR__ . \'/../..\' . \'/modules/wechat/backend/model/',
    'app\\modules\\page\\model\\' => '__DIR__ . \'/../..\' . \'/modules/page/backend/model/',
    'app\\modules\\codegen\\model\\' => '__DIR__ . \'/../..\' . \'/modules/codegen/backend/model/',
    'app\\modules\\customapi\\model\\' => '__DIR__ . \'/../..\' . \'/modules/customapi/backend/model/',
    'app\\modules\\miniapp\\model\\' => '__DIR__ . \'/../..\' . \'/modules/miniapp/backend/model/',
    'app\\modules\\order\\model\\' => '__DIR__ . \'/../..\' . \'/modules/order/backend/model/',
);

foreach ($newMappings as $namespace => $path) {
    $escaped = str_replace('\\', '\\\\', $namespace);
    if (strpos($content, "'{$escaped}' => array") === false) {
        $insert = "        '{$namespace}' =>\n        array (\n            0 => {$path},\n        ),\n";
        $content = str_replace("'app\\\\modules\\\\content\\\\model\\\\' =>", $insert . "        'app\\\\modules\\\\content\\\\model\\\\' =>", $content);
    }
}

file_put_contents($file, $content);
echo "Done\n";