<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require __DIR__ . '/header.php';
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

$csn = Request::getInt('csn');

// 只接受 POST，並驗證 Token（行內編輯可能連續儲存，不清除 Token）與相簿管理權限
if ('POST' !== Request::getMethod()
    || ! $GLOBALS['xoopsSecurity']->check(false)
    || ! can_manage_tad_gallery_cate($csn)) {
    header('HTTP/1.1 403 Forbidden');
    echo htmlspecialchars(_NOPERM, ENT_QUOTES, 'UTF-8');
    exit;
}

$value = Request::getString('value', '', 'POST');

$value = str_replace('<br>', '', $value);
$sql = 'UPDATE `' . $xoopsDB->prefix('tad_gallery_cate') . '` SET `content`=? WHERE `csn`=?';
Utility::query($sql, 'si', [$value, $csn]);
echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
