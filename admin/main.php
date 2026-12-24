<?php

use Xmf\Request;
use XoopsModules\Tadgallery\Tadgallery;
use XoopsModules\Tadgallery\Tools;
use XoopsModules\Tadtools\CategoryHelper;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tadtools\Ztree;
/*-----------引入檔案區--------------*/

$xoopsOption['template_main'] = 'tadgallery_admin.tpl';
require_once __DIR__ . '/header.php';
require_once dirname(__DIR__) . '/function.php';

/*-----------執行動作判斷區----------*/
$op      = Request::getString('op');
$new_csn = Request::getInt('new_csn');
$csn     = Request::getInt('csn');
$mode    = Request::getString('mode');
$kind    = Request::getString('kind');

// 會改變資料的操作：只接受 POST 並驗證 Token
$write_ops = ['del', 'move', 'add_good', 'del_good', 'add_tag', 'remove_tag', 'add_title', 'add_description', 'insert_tad_gallery_cate', 'delete_tad_gallery_cate', 'update_tad_gallery_cate'];
if (in_array($op, $write_ops, true)) {
    if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($_SERVER['PHP_SELF'], 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _NOPERM);
    }
}

switch ($op) {
    case 'del':
        batch_del();
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    case 'move':
        batch_move($new_csn);
        header("location: {$_SERVER['PHP_SELF']}?csn={$new_csn}");
        exit;

    case 'add_good':
        batch_add_good();
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    case 'del_good':
        batch_del_good();
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    case 'add_tag':
        batch_add_tag();
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    case 'remove_tag':
        batch_remove_tag();
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    case 'add_title':
        batch_add_title();
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    case 'add_description':
        batch_add_description();
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    case 'chg_mode':
        $_SESSION['gallery_list_mode'] = $mode;
        header("location: {$_SERVER['PHP_SELF']}?csn={$csn}");
        exit;

    //新增資料
    case 'insert_tad_gallery_cate':
        $csn = insert_tad_gallery_cate();
        header("location: {$_SERVER['PHP_SELF']}?csn=$csn");
        exit;

    //刪除資料
    case 'delete_tad_gallery_cate':
        delete_tad_gallery_cate($csn);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //更新資料
    case 'update_tad_gallery_cate':
        update_tad_gallery_cate($csn);
        header("location: {$_SERVER['PHP_SELF']}?csn=$csn");
        exit;

    //重新產生縮圖
    case 're_thumb':
        $n = re_thumb($csn, $kind);
        redirect_header("{$_SERVER['PHP_SELF']}?csn={$csn}", 3, "All ($n) OK!");
        break;

    //新增資料
    case 'tad_gallery_cate_form':
        list_tad_gallery_cate_tree($csn);
        tad_gallery_cate_form($csn);
        break;

    //預設動作
    default:
        list_tad_gallery_cate_tree($csn);
        list_tad_gallery($csn);
        $op = 'list_tad_gallery';
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('token_form', $GLOBALS['xoopsSecurity']->getTokenHTML());
// 後台的 AJAX（拖曳、排序）自動附上 Token
if ($xoTheme) {
    $xoTheme->addScript('', null, "jQuery.ajaxPrefilter(function(o){ if (o.type && o.type.toUpperCase() === 'POST' && /save_(drag|sort|cate_sort)\\.php/.test(o.url)) { o.data = (o.data ? o.data + '&' : '') + 'XOOPS_TOKEN_REQUEST=" . $GLOBALS['xoopsSecurity']->createToken() . "'; } });");
}
require_once __DIR__ . '/footer.php';

/*-----------function區--------------*/
//列出所有tad_gallery資料
function list_tad_gallery($csn = '')
{
    global $xoopsTpl, $xoTheme;

    // require_once XOOPS_ROOT_PATH . '/modules/tadgallery/class/Tadgallery.php';

    $tadgallery = new Tadgallery();

    Utility::get_jquery(true);
    $xoopsTpl->assign('csn', $csn);

    $cate = '';
    if (isset($csn)) {
        $cate = Tools::get_tad_gallery_cate($csn);
    }

    if (isset($_SESSION['gallery_list_mode']) and 'good' === $_SESSION['gallery_list_mode']) {
        $mode_select = '';
        $tadgallery->set_view_good(true);
        if ($csn) {
            $tadgallery->set_view_csn($csn);
        }
        $cate_option = $link_to_cate = '';
    } else {
        $mode_select = 'good';
        $tadgallery->set_view_good(false);
        $tadgallery->set_view_csn($csn);
        $link_to_cate = !empty($csn) ? sprintf(_MA_TADGAL_LINK_TO_CATE, $cate['title']) : '';
    }

    $tag_select  = tag_select('', 'add_tag');
    $cate_option = get_tad_gallery_cate_option();

    $xoopsTpl->assign('cate', $cate);
    $xoopsTpl->assign('cate_option', $cate_option);
    $xoopsTpl->assign('mode_select', $mode_select);
    $xoopsTpl->assign('link_to_cate', $link_to_cate);
    $xoopsTpl->assign('option', $cate_option);
    $xoopsTpl->assign('tag_select', $tag_select);

    if (\Xmf\Request::hasVar('gallery_list_mode', 'SESSION')) {
        $xoopsTpl->assign('gallery_list_mode', $_SESSION['gallery_list_mode']);
    }

    $tadgallery->set_admin_mode(true);
    $photo = $tadgallery->get_photos();
    $xoopsTpl->assign('photo', $photo);

    if ($xoTheme) {
        $xoTheme->addStylesheet('modules/tadgallery/class/jquery.thumbs/jquery.thumbs.css');
        $xoTheme->addScript('modules/tadgallery/class/jquery.thumbs/jquery.thumbs.js');
    }

    // 刪除相簿改用 POST 送出，Token 放在 POST body
    $SweetAlert2 = new SweetAlert2();
    $SweetAlert2->setVar('method', 'post');
    $SweetAlert2->render('delete_tad_gallery_cate_func', 'main.php', ['op' => 'delete_tad_gallery_cate', 'XOOPS_TOKEN_REQUEST' => $GLOBALS['xoopsSecurity']->createToken(), 'csn']);
}

//列出所有tad_gallery_cate資料
function list_tad_gallery_cate_tree($def_csn = '')
{
    global $xoopsDB, $xoopsTpl;

    // require_once XOOPS_ROOT_PATH . '/modules/tadgallery/class/Tadgallery.php';

    $tadgallery = new Tadgallery();

    if (\Xmf\Request::hasVar('gallery_list_mode', 'SESSION')) {
        $cate_count = $tadgallery->get_tad_gallery_cate_count($_SESSION['gallery_list_mode']);
    }

    $categoryHelper = new CategoryHelper('tad_gallery_cate', 'csn', 'of_csn', 'title');
    $path           = $categoryHelper->getCategoryPath($def_csn, 'tad_gallery');
    // $path = get_tadgallery_cate_path($def_csn);
    $path_arr = array_keys($path);
    $data[]   = "{ id:0, pId:0, name:'All', url:'main.php', target:'_self', open:true}";

    $sql    = 'SELECT `csn`, `of_csn`, `title` FROM `' . $xoopsDB->prefix('tad_gallery_cate') . '` ORDER BY `sort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    while (list($csn, $of_csn, $title) = $xoopsDB->fetchRow($result)) {
        $font_style = $def_csn == $csn ? ", font:{'background-color':'yellow', 'color':'black'}" : '';
        $csn        = (int) $csn;
        $of_csn     = (int) $of_csn;

        $open            = in_array($csn, $path_arr) ? 'true' : 'false';
        $display_counter = empty($cate_count[$csn]['file']) ? '' : " ({$cate_count[$csn]['file']})";
        // 相簿名稱由會員自行填寫，先轉成 JavaScript 字串，避免引號或標籤被當成程式
        $name            = json_encode($title . $display_counter, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        $data[]          = "{ id:{$csn}, pId:{$of_csn}, name:{$name}, url:'main.php?csn={$csn}', open: {$open} ,target:'_self' {$font_style}}";
    }

    $json = implode(",\n", $data);

    $ztree      = new Ztree('album_tree', $json, 'save_drag.php', 'save_cate_sort.php', 'of_csn', 'csn');
    $ztree_code = $ztree->render();
    // die('ztree_code:' . $ztree);
    $xoopsTpl->assign('ztree_code', $ztree_code);

    return $data;
}

//取得批次操作勾選的照片編號（一律轉為整數）
function get_batch_pics()
{
    return array_values(array_filter(array_map('intval', Request::getArray('pic', [], 'POST'))));
}

//批次搬移
function batch_move($new_csn = '')
{
    global $xoopsDB;
    if (\Xmf\Request::hasVar('pic', 'POST')) {
        $pics = implode(',', get_batch_pics() ?: [0]);
        $sql  = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `csn` =? WHERE `sn` IN(' . $pics . ')';
        Utility::query($sql, 'i', [$new_csn]) or Utility::web_error($sql, __FILE__, __LINE__);
    }

    return;
}

//批次新增精華
function batch_add_good()
{
    global $xoopsDB;
    if (\Xmf\Request::hasVar('pic', 'POST')) {
        $pics = implode(',', get_batch_pics() ?: [0]);
        $sql  = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `good` = ? WHERE `sn` IN (' . $pics . ')';
        Utility::query($sql, 's', ['1']) or Utility::web_error($sql, __FILE__, __LINE__);
    }

    return;
}

//批次新增標題
function batch_add_title()
{
    global $xoopsDB;
    if (\Xmf\Request::hasVar('pic', 'POST')) {
        $pics = implode(',', get_batch_pics() ?: [0]);
        $sql  = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `title` = ? WHERE `sn` IN (' . $pics . ')';
        Utility::query($sql, 's', [Request::getString('add_title', '', 'POST')]) or Utility::web_error($sql, __FILE__, __LINE__);
    }

    return;
}

//批次新增說明
function batch_add_description()
{
    global $xoopsDB;
    if (\Xmf\Request::hasVar('pic', 'POST')) {
        $pics = implode(',', get_batch_pics() ?: [0]);
        $sql  = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `description` = ? WHERE `sn` IN(' . $pics . ')';
        Utility::query($sql, 's', [Request::getText('add_description', '', 'POST')]) or Utility::web_error($sql, __FILE__, __LINE__);
    }
    return;
}

//批次加上標籤
function batch_add_tag()
{
    global $xoopsDB;

    $sel_tags_arr = Request::getArray('tag', [], 'POST');

    $new_tag = Request::getString('new_tag', '', 'POST');
    if (!empty($new_tag)) {
        $new_tags = explode(',', $new_tag);
        foreach ($new_tags as $t) {
            $t                = trim($t);
            $sel_tags_arr[$t] = $t;
        }
    }

    if (\Xmf\Request::hasVar('pic', 'POST')) {
        foreach (get_batch_pics() as $sn) {
            $sql           = 'SELECT `tag` FROM `' . $xoopsDB->prefix('tad_gallery') . '` WHERE `sn` = ?';
            $result        = Utility::query($sql, 'i', [$sn]) or Utility::web_error($sql, __FILE__, __LINE__);
            list($old_tad) = $xoopsDB->fetchRow($result);
            $old_tad_arr   = explode(',', $old_tad);
            foreach ($old_tad_arr as $t) {
                $t                = trim($t);
                $sel_tags_arr[$t] = $t;
            }
            $all_tags = implode(',', $sel_tags_arr);

            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `tag` = ? WHERE `sn` =?';
            Utility::query($sql, 'si', [$all_tags, $sn]) or Utility::web_error($sql, __FILE__, __LINE__);
        }
    }

    return;
}

//批次取消精選
function batch_del_good()
{
    global $xoopsDB;

    if (\Xmf\Request::hasVar('pic', 'POST')) {
        $pics = implode(',', get_batch_pics() ?: [0]);

        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `good` = ? WHERE `sn` IN (' . $pics . ')';
        Utility::query($sql, 's', ['0']) or Utility::web_error($sql, __FILE__, __LINE__);
    }
}

//批次清空標籤
function batch_remove_tag()
{
    global $xoopsDB;
    if (\Xmf\Request::hasVar('pic', 'POST')) {
        $pics = implode(',', get_batch_pics() ?: [0]);
        $sql  = 'UPDATE `' . $xoopsDB->prefix('tad_gallery') . '` SET `tag` = ? WHERE `sn` IN (' . $pics . ')';
        Utility::query($sql, 's', ['']) or Utility::web_error($sql, __FILE__, __LINE__);
    }
}

//批次刪除
function batch_del()
{
    if (\Xmf\Request::hasVar('pic', 'POST')) {
        foreach (get_batch_pics() as $sn) {
            delete_tad_gallery($sn);
        }
    }
}

//tad_gallery_cate編輯表單
function tad_gallery_cate_form($csn = '')
{
    global $xoopsModuleConfig, $cate_show_mode_array, $xoopsTpl;
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';

    //抓取預設值
    if (!empty($csn)) {
        $DBV = Tools::get_tad_gallery_cate($csn);
    } else {
        $DBV = [];
    }

    //預設值設定
    $csn                 = (!isset($DBV['csn'])) ? $csn : $DBV['csn'];
    $of_csn              = (!isset($DBV['of_csn'])) ? '' : $DBV['of_csn'];
    $title               = (!isset($DBV['title'])) ? '' : $DBV['title'];
    $content             = (!isset($DBV['content'])) ? '' : $DBV['content'];
    $enable_group        = (!isset($DBV['enable_group'])) ? '' : explode(',', $DBV['enable_group']);
    $enable_upload_group = (!isset($DBV['enable_upload_group'])) ? ['1'] : explode(',', $DBV['enable_upload_group']);
    $sort                = (!isset($DBV['sort'])) ? auto_get_csn_sort() : $DBV['sort'];
    $passwd              = (!isset($DBV['passwd'])) ? '' : $DBV['passwd'];
    $mode                = (!isset($DBV['mode'])) ? '' : $DBV['mode'];
    $show_mode           = (!isset($DBV['show_mode'])) ? $xoopsModuleConfig['index_mode'] : $DBV['show_mode'];
    $cover               = (!isset($DBV['cover'])) ? '' : $DBV['cover'];

    $op = (empty($csn)) ? 'insert_tad_gallery_cate' : 'update_tad_gallery_cate';

    $xoopsTpl->assign('csn', $csn);
    $xoopsTpl->assign('of_csn', $of_csn);

    $of_csn_def = '';
    if ($of_csn) {
        $of_cate    = Tools::get_tad_gallery_cate($of_csn);
        $of_csn_def = $of_cate['title'];
    }
    $xoopsTpl->assign('of_csn_def', $of_csn_def);

    $xoopsTpl->assign('title', $title);
    $xoopsTpl->assign('content', $content);
    $xoopsTpl->assign('sort', $sort);
    $xoopsTpl->assign('passwd', $passwd);
    $xoopsTpl->assign('mode', $mode);
    $xoopsTpl->assign('show_mode', $show_mode);
    $xoopsTpl->assign('cover', $cover);
    $xoopsTpl->assign('op', $op);
    $xoopsTpl->assign('cate', $DBV);
    $xoopsTpl->assign('tad_gallery_cate_option', get_tad_gallery_cate_option($csn, $of_csn));
    $cover_select = get_cover($csn, $cover);
    $xoopsTpl->assign('cover_select', $cover_select);

    //可見群組
    $SelectGroup_name = new \XoopsFormSelectGroup('', 'enable_group', false, $enable_group, 4, true);
    $SelectGroup_name->addOption('', _MA_TADGAL_ALL_OK, false);
    $SelectGroup_name->setExtra("class='form-control'");
    $enable_group = $SelectGroup_name->render();
    $xoopsTpl->assign('enable_group', $enable_group);

    //可上傳群組
    $SelectGroup_name = new \XoopsFormSelectGroup('', 'enable_upload_group', false, $enable_upload_group, 4, true);
    //$SelectGroup_name->addOption("", _MA_TADGAL_ALL_OK, false);
    $SelectGroup_name->setExtra("class='form-control'");
    $enable_upload_group = $SelectGroup_name->render();
    $xoopsTpl->assign('enable_upload_group', $enable_upload_group);

    $cate_show_option = '';
    foreach ($cate_show_mode_array as $key => $value) {
        $selected = ($show_mode == $key) ? "selected='selected'" : '';
        $cate_show_option .= "<option value='$key' $selected>$value</option>";
    }

    $xoopsTpl->assign('cate_show_option', $cate_show_option);

    $cover_default = (!empty($cover)) ? XOOPS_URL . '/uploads/tadgallery/' . Tools::url_path($cover) : '../images/folder_picture.png';
    $xoopsTpl->assign('cover_default', $cover_default);

    $categoryHelper = new CategoryHelper('tad_gallery_cate', 'csn', 'of_csn', 'title');
    $path           = $categoryHelper->getCategoryPath($csn, 'tad_gallery', false);
    // $path = get_tadgallery_cate_path($csn, false);
    $patharr  = array_keys($path);
    $path_arr = [];
    $i        = 0;
    foreach ($patharr as $k => $of_csn) {
        $j                       = $k + 1;
        $path_arr[$i]['of_csn']  = $of_csn;
        $path_arr[$i]['def_csn'] = $patharr[$j] ?? '';
        $i++;
    }
    $xoopsTpl->assign('path_arr', $path_arr);

    //套用formValidator驗證機制
    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();
}

//新增資料到tad_gallery_cate中
function insert_tad_gallery_cate()
{
    global $xoopsDB, $xoopsUser;
    if ('' === Request::getString('title', '', 'POST')) {
        return;
    }

    $enable_group = Request::getArray('enable_group', [], 'POST');
    if (empty($enable_group) or in_array('', $enable_group)) {
        $enable_group = '';
    } else {
        $enable_group = implode(',', array_map('intval', $enable_group));
    }

    $enable_upload_group = Request::getArray('enable_upload_group', [], 'POST');
    if (empty($enable_upload_group)) {
        $enable_upload_group = '1';
    } else {
        $enable_upload_group = implode(',', array_map('intval', $enable_upload_group));
    }

    $uid    = $xoopsUser->uid();
    $of_csn = Request::getInt('of_csn_menu', 0, 'POST');

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_gallery_cate') . '` (`of_csn`, `title`, `content`, `passwd`, `enable_group`, `enable_upload_group`, `sort`, `mode`, `show_mode`, `cover`, `no_hotlink`, `uid`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
    Utility::query($sql, 'isssssissssi', [$of_csn, Request::getString('title', '', 'POST'), Request::getText('content', '', 'POST'), Request::getString('passwd', '', 'POST'), (string) $enable_group, (string) $enable_upload_group, Request::getInt('sort', 0, 'POST'), Request::getString('mode', '', 'POST'), Request::getString('show_mode', 'normal', 'POST'), '', '', $uid]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $csn = $xoopsDB->getInsertId();

    return $csn;
}

//重新產生縮圖，沒有 $kind 就是全部縮圖
function re_thumb($csn = '', $kind = '')
{
    global $xoopsDB, $xoopsModuleConfig;
    if (empty($csn)) {
        return 0;
    }

    //找出分類下所有相片
    $sql    = 'SELECT `sn`, `filename`, `width`, `height`, `dir`, `post_date` FROM `' . $xoopsDB->prefix('tad_gallery') . '` WHERE `csn`=? ORDER BY `photo_sort`';
    $result = Utility::query($sql, 'i', [$csn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $n = 0;
    while (list($sn, $filename, $width, $height, $dir) = $xoopsDB->fetchRow($result)) {
        $b_thumb_name = photo_name($sn, 'b', 1, $filename, $dir);

        if ('m' === $kind or empty($kind)) {
            $m_thumb_name = photo_name($sn, 'm', 1, $filename, $dir);
            if ($width > $xoopsModuleConfig['thumbnail_m_width'] or $height > $xoopsModuleConfig['thumbnail_m_width']) {
                Utility::generateThumbnail($b_thumb_name, $m_thumb_name, $xoopsModuleConfig['thumbnail_m_width']);
            }
        }

        if ('s' === $kind or empty($kind)) {
            $m_thumb_name = photo_name($sn, 'm', 1, $filename, $dir);
            $s_thumb_name = photo_name($sn, 's', 1, $filename, $dir);
            if ($width > $xoopsModuleConfig['thumbnail_s_width'] or $height > $xoopsModuleConfig['thumbnail_s_width']) {
                Utility::generateThumbnail($m_thumb_name, $s_thumb_name, $xoopsModuleConfig['thumbnail_s_width']);
            }
        }

        $n++;
    }
    return $n;
}

//封面圖選單
function get_cover($csn = '', $cover = '')
{
    global $xoopsDB;
    if (empty($csn)) {
        return "<option value=''>" . _MD_TADGAL_COVER . '</option>';
    }

    $sql    = 'SELECT `csn` FROM `' . $xoopsDB->prefix('tad_gallery_cate') . '` WHERE `csn` = ? OR `of_csn` = ?';
    $result = Utility::query($sql, 'ii', [$csn, $csn]) or Utility::web_error($sql, __FILE__, __LINE__);
    while (list($all_csn) = $xoopsDB->fetchRow($result)) {
        $csn_arr[] = $all_csn;
    }

    $csn_arr_str = implode(',', $csn_arr);

    $sql    = 'SELECT `sn`, `dir`, `filename` FROM `' . $xoopsDB->prefix('tad_gallery') . '` WHERE `csn` IN(?) ORDER BY `filename`';
    $result = Utility::query($sql, 's', [$csn_arr_str]) or Utility::web_error($sql, __FILE__, __LINE__);

    $option = '';
    while (list($sn, $dir, $filename) = $xoopsDB->fetchRow($result)) {
        $selected = ("small/{$dir}/{$sn}_s_{$filename}" === $cover) ? 'selected' : '';
        $esc_filename = htmlspecialchars((string) $filename, ENT_QUOTES, 'UTF-8');
        $option .= "<option value='small/{$dir}/{$sn}_s_{$esc_filename}' $selected>{$esc_filename}</option>";
    }

    return $option;
}
