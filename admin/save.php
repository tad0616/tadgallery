<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

// 只允許修改這些欄位，欄位名稱不可由使用者任意指定
$allow_cols = ['title', 'description'];

$col_name = Request::getString('col_name', '', 'POST');
$sn       = Request::getInt('sn', 0, 'POST');

if ('POST' !== Request::getMethod()
    || ! $GLOBALS['xoopsSecurity']->check(false)
    || ! in_array($col_name, $allow_cols, true)
    || empty($sn)) {
    header('HTTP/1.1 403 Forbidden');
    echo htmlspecialchars(_NOPERM, ENT_QUOTES, 'UTF-8');
    exit;
}

$value = Request::getString('value', '', 'POST');

$sql = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `' . $col_name . '`=? WHERE `sn`=?';
Utility::query($sql, 'si', [$value, $sn]);

echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
