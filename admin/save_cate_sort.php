<?php
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

// 只接受 POST 並驗證 Token（同一頁可能連續操作，不清除 Token）
if ('POST' !== \Xmf\Request::getMethod() || !$GLOBALS['xoopsSecurity']->check(false)) {
    header('HTTP/1.1 403 Forbidden');
    exit(_NOPERM);
}

$csn = \Xmf\Request::getInt('csn', 0, 'POST');
$sort = \Xmf\Request::getInt('sort', 0, 'POST');
$sql = 'UPDATE `' . $xoopsDB->prefix('tad_gallery_cate') . '` SET `sort`=? WHERE `csn`=?';
Utility::query($sql, 'ii', [$sort, $csn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

echo _TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")";
