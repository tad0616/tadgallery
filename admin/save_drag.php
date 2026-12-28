<?php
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

// 只接受 POST 並驗證 Token（同一頁可能連續操作，不清除 Token）
if ('POST' !== \Xmf\Request::getMethod() || !$GLOBALS['xoopsSecurity']->check(false)) {
    header('HTTP/1.1 403 Forbidden');
    exit(_NOPERM);
}

$of_csn = \Xmf\Request::getInt('of_csn', 0, 'POST');
$csn = \Xmf\Request::getInt('csn', 0, 'POST');

// 不可移到自己或自己的子相簿底下
if ($of_csn === $csn) {
    die((defined('_MA_TREETABLE_MOVE_ERROR1') ? _MA_TREETABLE_MOVE_ERROR1 : 'Move failed!') . ' (' . date('Y-m-d H:i:s') . ')');
}
if (chk_cate_path($csn, $of_csn)) {
    die((defined('_MA_TREETABLE_MOVE_ERROR2') ? _MA_TREETABLE_MOVE_ERROR2 : 'Move failed!') . ' (' . date('Y-m-d H:i:s') . ')');
}

$sql = 'UPDATE `' . $xoopsDB->prefix('tad_gallery_cate') . '` SET `of_csn`=? WHERE `csn`=?';
Utility::query($sql, 'ii', [$of_csn, $csn]) or die('Reset Fail! (' . date('Y-m-d H:i:s') . ')');

echo _MA_TREETABLE_MOVE_OK . ' (' . date('Y-m-d H:i:s') . ')';

//檢查目的地編號是否在其子目錄下
function chk_cate_path($csn, $to_csn)
{
    global $xoopsDB;
    //抓出子目錄的編號
    $sql = 'SELECT `csn` FROM `' . $xoopsDB->prefix('tad_gallery_cate') . '` WHERE `of_csn`=?';
    $result = Utility::query($sql, 'i', [$csn]) or Utility::web_error($sql, __FILE__, __LINE__);
    while (list($sub_csn) = $xoopsDB->fetchRow($result)) {
        if (chk_cate_path($sub_csn, $to_csn)) {
            return true;
        }

        if ($sub_csn == $to_csn) {
            return true;
        }
    }

    return false;
}
