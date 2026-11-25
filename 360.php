<?php
use Xmf\Request;
use XoopsModules\Tadgallery\Tools;
require_once __DIR__ . '/header.php';

// 不採用網址傳入的 file，改由 sn 在伺服器端取得照片網址，並檢查相簿觀看權限
$sn    = Request::getInt('sn');
$pic   = Tools::get_tad_gallery($sn);
$photo = '';
if (!empty($pic['sn'])) {
    $ok_cat = Tools::chk_cate_power();
    if (empty($pic['csn']) || in_array((int) $pic['csn'], $ok_cat, true)) {
        $photo = Tools::get_pic_url($pic['dir'], $pic['sn'], $pic['filename']);
    }
}
if ('' === $photo) {
    header('HTTP/1.1 404 Not Found');
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A simple example</title>
    <link rel="stylesheet" href="class/pannellum/pannellum.css">
    <script type="text/javascript" src="class/pannellum/pannellum.js"></script>
    <style>
        html, body {
            height: 100%;
            margin: 0px;
        }

        #panorama {
          width: 100%;
          height: 100%;
        }
    </style>
</head>
<body>
<div id="panorama"></div>
<script>
pannellum.viewer('panorama', {
    "type": "equirectangular",
    "autoLoad":true,
    "panorama": <?php echo json_encode($photo, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>
});
</script>

</body>
</html>
