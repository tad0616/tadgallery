<?php
use Xmf\Request;
use XoopsModules\Tadgallery\Tools;
use XoopsModules\Tadtools\EasyResponsiveTabs;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require_once 'header.php';
$xoopsOption['template_main'] = 'tadgallery_upload.tpl';

if ((!empty($upload_powers) and isset($xoopsUser) && \is_object($xoopsUser)) or $tad_gallery_adm) {
    require XOOPS_ROOT_PATH . '/header.php';
} else {
    redirect_header(XOOPS_URL . '/user.php', 3, _TADGAL_NO_UPLOAD_POWER);
}

/*-----------執行動作判斷區----------*/
$op       = Request::getString('op');
$sn       = Request::getInt('sn');
$csn      = Request::getInt('csn');
$csn_menu = Request::getArray('csn_menu');
$new_csn  = Request::getString('new_csn');

// 上傳與匯入會寫入檔案與資料：只接受 POST 並驗證 Token
if (in_array($op, ['insert_tad_gallery', 'upload_muti_file', 'upload_zip_file', 'import_tad_gallery'], true)) {
    if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('uploads.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _NOPERM);
    }
}

switch ($op) {
    case 'insert_tad_gallery':
        $sn = insert_tad_gallery();
        redirect_header("view.php?sn=$sn", 1, sprintf(_MD_TADGAL_IMPORT_UPLOADS_OK, $filename));
        break;

    case 'upload_muti_file':
        $csn = upload_muti_file();
        redirect_header("index.php?csn=$csn", 1, sprintf(_MD_TADGAL_IMPORT_UPLOADS_OK, $filename));
        break;
    case 'upload_zip_file':
        upload_zip_file();
        header('location: uploads.php#photosTab4');
        exit;

    case 'import_tad_gallery':
        $csn = import_tad_gallery($csn_menu, $new_csn, Request::getArray('all', [], 'POST'), Request::getArray('import', [], 'POST'));
        header("location: index.php?csn=$csn");
        exit;
    default:
        uploads_tabs($csn);
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoTheme->addStylesheet('modules/tadtools/css/my-input.css');
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

function uploads_tabs($def_csn = '')
{
    global $xoopsTpl;

    $xoopsTpl->assign('tad_gallery_form', tad_gallery_form());
    $xoopsTpl->assign('def_csn', $def_csn);

    $EasyResponsiveTabs = new EasyResponsiveTabs('#photosTab');
    $EasyResponsiveTabs->render();

    $tad_gallery_cate_option = get_tad_gallery_cate_option($def_csn);
    $xoopsTpl->assign('tad_gallery_cate_option', $tad_gallery_cate_option);

    //找出要匯入的圖
    $pics = is_dir(_TADGAL_UP_IMPORT_DIR) ? read_dir_pic(_TADGAL_UP_IMPORT_DIR) : '';

    //預設值設定
    $xoopsTpl->assign('pics', $pics);
    // 同一個 Token 會放進四個表單，getTokenHTML() 會帶 id，改成不含 id 的隱藏欄位避免 HTML id 重複
    $import_token = htmlspecialchars($GLOBALS['xoopsSecurity']->createToken(), ENT_QUOTES, 'UTF-8');
    $xoopsTpl->assign('import_token', '<input type="hidden" name="XOOPS_TOKEN_REQUEST" value="' . $import_token . '">');
}

//tad_gallery編輯表單
function tad_gallery_form($sn = '')
{
    global $xoopsTpl;

    //抓取預設值
    if (!empty($sn)) {
        $DBV = Tools::get_tad_gallery($sn);
    } else {
        $DBV = [];
    }

    //預設值設定

    $sn    = (!isset($DBV['sn'])) ? '' : $DBV['sn'];
    $title = (!isset($DBV['title'])) ? '' : $DBV['title'];
    $tag   = (!isset($DBV['tag'])) ? '' : $DBV['tag'];

    $op = (empty($sn)) ? 'insert_tad_gallery' : 'update_tad_gallery';

    $xoopsTpl->assign('title', $title);
    $xoopsTpl->assign('op', $op);
    $xoopsTpl->assign('sn', $sn);

    $tag_select = tag_select($tag);
    $xoopsTpl->assign('tag_select', $tag_select);
}

//新增資料到tad_gallery中
function insert_tad_gallery()
{
    global $xoopsDB, $xoopsUser, $xoopsModuleConfig;

    $csn     = Request::getInt('csn_menu', 0, 'POST');
    $new_csn = Request::getString('new_csn', '', 'POST');
    if (!empty($new_csn)) {
        $csn = add_tad_gallery_cate($csn, $new_csn, Request::getInt('sort', 0, 'POST'));
    }

    if (!can_upload_to_cate($csn)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _TADGAL_NO_UPLOAD_POWER);
    }

    $uid = $xoopsUser->uid();
    $sn  = 0;

    //處理上傳的檔案
    if (!empty($_FILES['image']['name'])) {
        // 只接受真的經由 HTTP 上傳、且為允許圖片類型的檔案
        $up_name = safe_upload_filename($_FILES['image']['name']);
        $img     = is_uploaded_file($_FILES['image']['tmp_name']) ? chk_upload_image($_FILES['image']['tmp_name'], $up_name) : false;
        if (false === $img) {
            redirect_header($_SERVER['PHP_SELF'], 5, _MD_TADGAL_UPLOAD_NOT_IMAGE);
        }

        //若需要轉方向的話
        $angle = 0;

        $width  = $img['width'];
        $height = $img['height'];
        $is360  = Request::getInt('is360', 0, 'POST');

        //讀取exif資訊
        if (function_exists('exif_read_data')) {
            $result = exif_read_data($_FILES['image']['tmp_name'], 0, true);
            // die(var_export($result));
            $creat_date = $result['IFD0']['DateTime'];
            $Model360   = get360_arr();
            if (in_array($result['IFD0']['Model'], $Model360)) {
                $is360 = 1;
            }

            //直拍照片
            if (6 == $result['IFD0']['Orientation']) {
                $angle = 270;
            } elseif (8 == $result['IFD0']['Orientation']) {
                $angle = 90;
            }
        } else {
            $creat_date = date('Y-m-d');
        }
        $dir  = (empty($creat_date) or '2' != mb_substr($creat_date, 0, 1)) ? date('Y_m_d') : str_replace(':', '_', mb_substr($result['IFD0']['DateTime'], 0, 10));
        // 存放目錄只接受 YYYY_MM_DD 格式，避免 EXIF 內容造成路徑穿越
        if (!preg_match('/^\d{4}_\d{2}_\d{2}$/', $dir)) {
            $dir = date('Y_m_d');
        }
        $exif = mk_exif($result);

        $now = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));
        $csn = (int) $csn;

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_gallery') . '` (
            `csn`, `title`, `description`, `filename`, `size`, `type`, `width`, `height`, `dir`, `uid`, `post_date`, `counter`, `exif`, `tag`, `good`, `photo_sort`, `is360`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, ?)';

        Utility::query($sql, 'isssisiisisisss', [$csn, Request::getString('title', '', 'POST'), Request::getText('description', '', 'POST'), $up_name, (int) $_FILES['image']['size'], $img['type'], $width, $height, $dir, $uid, $now, 0, $exif, '', $is360]) or Utility::web_error($sql, __FILE__, __LINE__);

        //取得最後新增資料的流水編號
        $sn = $xoopsDB->getInsertId();

        Utility::mk_dir(_TADGAL_UP_FILE_DIR);
        Utility::mk_dir(_TADGAL_UP_FILE_DIR . $dir);
        Utility::mk_dir(_TADGAL_UP_FILE_DIR . 'small/' . $dir);
        Utility::mk_dir(_TADGAL_UP_FILE_DIR . 'medium/' . $dir);

        $filename = photo_name($sn, 'source', 1);

        if (move_uploaded_file($_FILES['image']['tmp_name'], $filename)) {
            $m_thumb_name = photo_name($sn, 'm', 1);
            $s_thumb_name = photo_name($sn, 's', 1);

            if ($width > $xoopsModuleConfig['thumbnail_s_width'] or $height > $xoopsModuleConfig['thumbnail_s_width']) {
                Utility::generateThumbnail($filename, $s_thumb_name, $xoopsModuleConfig['thumbnail_s_width'], $angle);
            }

            if ($width > $xoopsModuleConfig['thumbnail_m_width'] or $height > $xoopsModuleConfig['thumbnail_m_width']) {
                Utility::generateThumbnail($filename, $m_thumb_name, $xoopsModuleConfig['thumbnail_m_width'], $angle);
            }

            if (!$is360) {
                if (!empty($xoopsModuleConfig['thumbnail_b_width']) and ($width > $xoopsModuleConfig['thumbnail_b_width'] or $height > $xoopsModuleConfig['thumbnail_b_width'])) {
                    Utility::generateThumbnail($filename, $filename, $xoopsModuleConfig['thumbnail_b_width'], $angle);
                }
            }
        } else {
            redirect_header($_SERVER['PHP_SELF'], 5, sprintf(_MD_TADGAL_IMPORT_UPLOADS_ERROR, $filename));
        }
    }

    return $sn;
}

//上傳圖檔
function upload_muti_file()
{
    global $xoopsDB, $xoopsUser, $xoopsModuleConfig;

    $csn = 0;
    $csn = Request::getInt('csn', 0, 'POST');

    $new_csn = Request::getString('new_csn', '', 'POST');
    if (!empty($new_csn)) {
        $csn = add_tad_gallery_cate($csn, $new_csn, Request::getInt('sort', 0, 'POST'));
    }

    if (!can_upload_to_cate($csn)) {
        redirect_header($_SERVER['PHP_SELF'], 3, _TADGAL_NO_UPLOAD_POWER);
    }

    $uid = $xoopsUser->uid();

    //取消上傳時間限制
    set_time_limit(0);

    //設置上傳大小
    ini_set('memory_limit', '100M');

    $files = [];
    foreach ($_FILES['upfile'] as $k => $l) {
        foreach ($l as $i => $v) {
            if (empty($v)) {
                continue;
            }

            if (!array_key_exists($i, $files)) {
                $files[$i] = [];
            }
            $files[$i][$k] = $v;
        }
    }

    $sort = 0;

    $Model360 = get360_arr();
    foreach ($files as $i => $file) {
        if (empty($file['tmp_name'])) {
            continue;
        }

        // 只接受真的經由 HTTP 上傳、且為允許圖片類型的檔案，其餘略過
        $up_name = safe_upload_filename($file['name']);
        $img     = is_uploaded_file($file['tmp_name']) ? chk_upload_image($file['tmp_name'], $up_name) : false;
        if (false === $img) {
            continue;
        }

        //若需要轉方向的話
        $angle = 0;

        $width  = $img['width'];
        $height = $img['height'];
        $is360  = Request::getInt('is360', 0, 'POST');

        //讀取exif資訊
        if (function_exists('exif_read_data')) {
            $result     = exif_read_data($file['tmp_name'], 0, true);
            $creat_date = $result['IFD0']['DateTime'];
            if (in_array($result['IFD0']['Model'], $Model360)) {
                $is360 = 1;
            }

            //直拍照片
            if (6 == $result['IFD0']['Orientation']) {
                $angle = 270;
            } elseif (8 == $result['IFD0']['Orientation']) {
                $angle = 90;
            }
        } else {
            $creat_date = date('Y-m-d');
        }

        $dir  = (empty($creat_date) or '2' != mb_substr($creat_date, 0, 1)) ? date('Y_m_d') : str_replace([':', '-', '/'], '_', mb_substr($result['IFD0']['DateTime'], 0, 10));
        // 存放目錄只接受 YYYY_MM_DD 格式，避免 EXIF 內容造成路徑穿越
        if (!preg_match('/^\d{4}_\d{2}_\d{2}$/', $dir)) {
            $dir = date('Y_m_d');
        }
        $exif = mk_exif($result);

        $now = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));
        $csn = (int) $csn;
        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_gallery') . '` (`csn`, `title`, `description`, `filename`, `size`, `type`, `width`, `height`, `dir`, `uid`, `post_date`, `counter`, `exif`, `tag`, `good`, `photo_sort`, `is360`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        Utility::query($sql, 'isssisiisisisssis', [$csn, '', '', $up_name, (int) $file['size'], $img['type'], $width, $height, $dir, $uid, $now, 0, $exif, '', '0', $sort, $is360]) or Utility::web_error($sql, __FILE__, __LINE__);
        $sort++;
        //取得最後新增資料的流水編號
        $sn = $xoopsDB->getInsertId();

        Utility::mk_dir(_TADGAL_UP_FILE_DIR . $dir);
        Utility::mk_dir(_TADGAL_UP_FILE_DIR . 'small/' . $dir);
        Utility::mk_dir(_TADGAL_UP_FILE_DIR . 'medium/' . $dir);

        $filename = photo_name($sn, 'source', 1);

        if (move_uploaded_file($file['tmp_name'], $filename)) {
            $m_thumb_name = photo_name($sn, 'm', 1);
            $s_thumb_name = photo_name($sn, 's', 1);

            if ($width > $xoopsModuleConfig['thumbnail_s_width'] or $height > $xoopsModuleConfig['thumbnail_s_width']) {
                Utility::generateThumbnail($filename, $s_thumb_name, $xoopsModuleConfig['thumbnail_s_width'], $angle);
            }

            if ($width > $xoopsModuleConfig['thumbnail_m_width'] or $height > $xoopsModuleConfig['thumbnail_m_width']) {
                Utility::generateThumbnail($filename, $m_thumb_name, $xoopsModuleConfig['thumbnail_m_width'], $angle);
            }

            if (!$is360) {
                if (!empty($xoopsModuleConfig['thumbnail_b_width']) and ($width > $xoopsModuleConfig['thumbnail_b_width'] or $height > $xoopsModuleConfig['thumbnail_b_width'])) {
                    Utility::generateThumbnail($filename, $filename, $xoopsModuleConfig['thumbnail_b_width'], $angle);
                }
            }
        }
    }

    return $csn;
}

//上傳壓縮圖檔
function upload_zip_file()
{

    //取消上傳時間限制
    set_time_limit(0);

    //設置上傳大小
    ini_set('memory_limit', '100M');

    if (empty($_FILES['zipfile']['tmp_name']) || !is_uploaded_file($_FILES['zipfile']['tmp_name'])
        || 'zip' !== mb_strtolower(pathinfo((string) $_FILES['zipfile']['name'], PATHINFO_EXTENSION))) {
        return;
    }

    require_once __DIR__ . '/class/dunzip2/dUnzip2.inc.php';
    require_once __DIR__ . '/class/dunzip2/dZip.inc.php';
    $zip  = new dUnzip2($_FILES['zipfile']['tmp_name']);
    $list = $zip->getList();
    if (!is_array($list)) {
        return;
    }

    Utility::mk_dir(_TADGAL_UP_IMPORT_DIR);
    $allow_ext = ['jpg', 'jpeg', 'png', 'gif'];

    // 不使用 unzipAll()：逐一解壓，只取檔名（不保留壓縮檔內路徑，避免 zip slip），
    // 且只解出允許的圖片副檔名，解出後再檢查實際內容
    foreach ($list as $entry => $trash) {
        if ('/' === mb_substr($entry, -1)) {
            continue;
        }
        $name = safe_upload_filename($entry);
        $ext  = mb_strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ('' === $name || '.' === mb_substr($name, 0, 1) || !in_array($ext, $allow_ext, true)) {
            continue;
        }

        $target = _TADGAL_UP_IMPORT_DIR . $name;
        $n      = 1;
        while (file_exists($target)) {
            $target = _TADGAL_UP_IMPORT_DIR . $n . '_' . $name;
            $n++;
        }

        $zip->unzip($entry, $target, 0);
        if (is_file($target) && false === chk_upload_image($target, $name)) {
            unlink($target);
        }
    }
}

//新增資料到tad_gallery中
function import_tad_gallery($csn_menu = [], $new_csn = '', $all = [], $import = [])
{
    global $xoopsDB, $xoopsUser, $xoopsModuleConfig, $tad_gallery_adm;
    $csn = 0;
    krsort($csn_menu);
    foreach ($csn_menu as $cate_sn) {
        if (empty($cate_sn)) {
            continue;
        }
        $csn = (int) $cate_sn;
        break;
    }
    if (!empty($new_csn)) {
        $csn = add_tad_gallery_cate($csn, $new_csn);
    }
    $csn = (int) $csn;

    // 目標相簿必須是目前使用者可上傳的相簿
    $upload_powers = Tools::chk_cate_power('upload');
    if (empty($csn) || (!$tad_gallery_adm && !in_array($csn, $upload_powers, true))) {
        redirect_header($_SERVER['PHP_SELF'], 3, _TADGAL_NO_UPLOAD_POWER);
    }

    $uid = $xoopsUser->uid();

    //處理上傳的檔案
    $sort = 0;
    foreach ($all as $i => $source_file) {
        // 只處理位於目前使用者匯入目錄內的實體檔案，其他路徑一律略過
        $source_file = get_import_source_path($source_file);
        if (false === $source_file) {
            continue;
        }

        $want_upload = isset($import[$i]['upload']) && '1' === (string) $import[$i]['upload'];
        if (!$want_upload) {
            unlink($source_file);
            continue;
        }

        // 檔案資訊一律由伺服器重新讀取，不採用表單送來的值
        $info = get_import_pic_info($source_file);
        if (false === $info) {
            unlink($source_file);
            continue;
        }

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_gallery') . '` ( `csn`, `title`, `description`, `filename`, `size`, `type`, `width`, `height`, `dir`, `uid`, `post_date`, `counter`, `exif`, `tag`, `good`, `photo_sort`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        Utility::query($sql, 'isssisiisisisssi', [$csn, '', '', $info['filename'], $info['size'], $info['type'], $info['width'], $info['height'], $info['dir'], $uid, $info['post_date'], '0', $info['exif'], '', '0', $sort]) or Utility::web_error($sql, __FILE__, __LINE__);
        $sort++;
        //取得最後新增資料的流水編號
        $sn = $xoopsDB->getInsertId();

        set_time_limit(0);

        Utility::mk_dir(_TADGAL_UP_FILE_DIR . $info['dir']);
        Utility::mk_dir(_TADGAL_UP_FILE_DIR . 'small/' . $info['dir']);
        Utility::mk_dir(_TADGAL_UP_FILE_DIR . 'medium/' . $info['dir']);

        $filename = photo_name($sn, 'source', 1);
        if (rename($source_file, $filename)) {
            $m_thumb_name = photo_name($sn, 'm', 1);
            $s_thumb_name = photo_name($sn, 's', 1);

            if ($info['width'] > $xoopsModuleConfig['thumbnail_s_width'] or $info['height'] > $xoopsModuleConfig['thumbnail_s_width']) {
                Utility::generateThumbnail($filename, $s_thumb_name, $xoopsModuleConfig['thumbnail_s_width'], $info['angle']);
            }
            if ($info['width'] > $xoopsModuleConfig['thumbnail_m_width'] or $info['height'] > $xoopsModuleConfig['thumbnail_m_width']) {
                Utility::generateThumbnail($filename, $m_thumb_name, $xoopsModuleConfig['thumbnail_m_width'], $info['angle']);
            }
            if (!empty($xoopsModuleConfig['thumbnail_b_width']) and ($info['width'] > $xoopsModuleConfig['thumbnail_b_width'] or $info['height'] > $xoopsModuleConfig['thumbnail_b_width'])) {
                Utility::generateThumbnail($filename, $filename, $xoopsModuleConfig['thumbnail_b_width'], $info['angle']);
            }
        } else {
            $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_gallery') . '` WHERE `sn`=?';
            Utility::query($sql, 'i', [$sn]);
            redirect_header($_SERVER['PHP_SELF'], 5, sprintf(_MD_TADGAL_IMPORT_IMPORT_ERROR, $source_file, $filename));
        }
    }
    Utility::rrmdir(_TADGAL_UP_IMPORT_DIR);

    return $csn;
}

//確認匯入來源檔位於目前使用者的匯入目錄內，回傳實際路徑；不合法則回傳 false
function get_import_source_path($source_file = '')
{
    if (!is_string($source_file) || '' === $source_file) {
        return false;
    }

    $base = realpath(_TADGAL_UP_IMPORT_DIR);
    $real = realpath($source_file);
    if (false === $base || false === $real || !is_file($real)) {
        return false;
    }

    $base = rtrim(str_replace('\\', '/', $base), '/') . '/';
    $norm = str_replace('\\', '/', $real);
    if (0 !== strncasecmp($norm, $base, strlen($base))) {
        return false;
    }

    return $real;
}

//檢查檔案是否為允許的圖片（副檔名＋實際內容），通過回傳 [type, width, height, imagetype]，否則回傳 false
function chk_upload_image($file = '', $name = '')
{
    $allow_ext  = ['jpg', 'jpeg', 'png', 'gif'];
    $allow_mime = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png', IMAGETYPE_GIF => 'image/gif'];

    if (!is_string($file) || '' === $file || !is_file($file) || !is_string($name) || '' === $name) {
        return false;
    }

    $ext = mb_strtolower(pathinfo(basename($name), PATHINFO_EXTENSION));
    if (!in_array($ext, $allow_ext, true)) {
        return false;
    }

    $pic = getimagesize($file);
    if (false === $pic || !isset($allow_mime[$pic[2]])) {
        return false;
    }

    // 有 fileinfo 時再比對一次實際 MIME
    if (class_exists('finfo')) {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file);
        if (false !== $mime && $mime !== $allow_mime[$pic[2]]) {
            return false;
        }
    }

    return ['type' => $allow_mime[$pic[2]], 'width' => (int) $pic[0], 'height' => (int) $pic[1], 'imagetype' => $pic[2]];
}

//取得上傳檔案可安全使用的檔名（只取檔名部分，去除控制字元與路徑符號）
function safe_upload_filename($name = '')
{
    $name = basename(str_replace('\\', '/', (string) $name));
    $name = preg_replace('/[\x00-\x1F\x7F\/\\\\:*?"<>|]/u', '_', $name);

    return (string) $name;
}

//由伺服器端讀取匯入圖片的資訊；不是允許的圖片類型則回傳 false
function get_import_pic_info($file = '')
{
    $filename = safe_upload_filename(basename($file));
    $img      = chk_upload_image($file, $filename);
    if (false === $img) {
        return false;
    }
    $pic        = [$img['width'], $img['height'], $img['imagetype']];
    $allow_mime = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png', IMAGETYPE_GIF => 'image/gif'];

    $angle      = 0;
    $result     = [];
    $creat_date = '';
    if (function_exists('exif_read_data') && IMAGETYPE_JPEG === $pic[2]) {
        $result = exif_read_data($file, 0, true);
        if (!is_array($result)) {
            $result = [];
        }
        $creat_date = isset($result['IFD0']['DateTime']) ? (string) $result['IFD0']['DateTime'] : '';
        $orientation = isset($result['IFD0']['Orientation']) ? (int) $result['IFD0']['Orientation'] : 0;
        if (6 === $orientation) {
            $angle = 270;
        } elseif (8 === $orientation) {
            $angle = 90;
        }
    }

    // 存放目錄只接受 YYYY_MM_DD 格式，避免路徑穿越
    $dir = str_replace([':', '-', '/'], '_', mb_substr($creat_date, 0, 10));
    if (!preg_match('/^\d{4}_\d{2}_\d{2}$/', $dir)) {
        $dir = date('Y_m_d');
    }

    if (_CHARSET === 'UTF-8') {
        $filename = Utility::to_utf8($filename);
    }

    return [
        'filename'  => $filename,
        'size'      => (int) filesize($file),
        'type'      => $allow_mime[$pic[2]],
        'width'     => (int) $pic[0],
        'height'    => (int) $pic[1],
        'dir'       => $dir,
        'post_date' => $creat_date,
        'angle'     => $angle,
        'exif'      => mk_exif($result),
    ];
}

//讀取目錄下圖片
function read_dir_pic($main_dir = '')
{
    global $xoopsDB;
    $pics = '';
    // $post_max_size = ini_get('post_max_size');
    //$size_limit=intval($post_max_size) * 0.5  * 1024 * 1024;

    $Model360 = get360_arr();
    if ('/' !== mb_substr($main_dir, -1)) {
        $main_dir = $main_dir . '/';
    }

    if ($dh = opendir($main_dir)) {
        $total_size = 0;
        $i          = 1;
        while (false !== ($file = readdir($dh))) {
            if ('.' === mb_substr($file, 0, 1)) {
                continue;
            }

            if (is_dir($main_dir . $file)) {
                $pic = read_dir_pic($main_dir . $file);
                $pics .= $pic['pics'];
                $total_size += $pic['total_size'];
            } else {
                //若需要轉方向的話
                $angle = 0;

                //讀取exif資訊
                $result     = exif_read_data($main_dir . $file, 0, true);
                $creat_date = $result['IFD0']['DateTime'];
                $dir        = (empty($creat_date) or '2' != mb_substr($creat_date, 0, 1)) ? date('Y_m_d') : str_replace(':', '_', mb_substr($result['IFD0']['DateTime'], 0, 10));
                if (in_array($result['IFD0']['Model'], $Model360)) {
                    $is360 = 1;
                }

                //直拍照片
                if (6 == $result['IFD0']['Orientation']) {
                    $angle = 270;
                } elseif (8 == $result['IFD0']['Orientation']) {
                    $angle = 90;
                }
                $exif = mk_exif($result);

                $size = filesize($main_dir . $file);

                $total_size += (int) $size;

                $size_txt = sizef($size);
                $pic      = getimagesize($main_dir . $file);
                $width    = $pic[0];
                $height   = $pic[1];

                $subname = mb_strtolower(mb_substr($file, -3));
                if ('jpg' === $subname or 'peg' === $subname) {
                    $type = 'image/jpeg';
                } elseif ('png' === $subname) {
                    $type = 'image/png';
                } elseif ('gif' === $subname) {
                    $type = 'image/gif';
                } else {
                    $type = $subname;
                    continue;
                }

                $sql                        = 'SELECT `width`,`height` FROM `' . $xoopsDB->prefix('tad_gallery') . '` WHERE `filename`=? AND `size`=?';
                $result                     = Utility::query($sql, 'ss', [$file, $size]) or Utility::web_error($sql, __FILE__, __LINE__);
                list($db_width, $db_height) = $xoopsDB->fetchRow($result);
                if ($db_width == $width and $db_height == $height) {
                    $checked = "disabled='disabled'";
                    $upload  = '0';
                    $status  = _MD_TADGAL_IMPORT_EXIST;
                } else {
                    $checked = 'checked';
                    $upload  = '1';
                    $status  = $type;
                }

                if (_CHARSET === 'UTF-8') {
                    $file = Utility::to_utf8($file);
                }

                $pics .= "
                <tr>
                    <td style='font-size: 0.8em'>$i</td>
                    <td style='font-size: 0.8em'>
                        <input type='hidden' name='all[$i]' value='" . $main_dir . $file . "'>
                        <input type='checkbox' name='import[$i][upload]' value='1' $checked>
                        {$file}
                        <input type='hidden' name='import[$i][filename]' value='{$file}'></td>
                    <td style='font-size: 0.8em'>$dir<input type='hidden' name='import[$i][dir]' value='{$dir}'></td>
                    <td style='font-size: 0.8em'>$width x $height
                        <input type='hidden' name='import[$i][post_date]' value='{$creat_date}'>
                        <input type='hidden' name='import[$i][width]' value='{$width}'>
                        <input type='hidden' name='import[$i][height]' value='{$height}'>
                        <input type='hidden' name='import[$i][angle]' value='{$angle}'>
                    </td>
                    <td style='font-size: 0.8em'>$size_txt<input type='hidden' name='import[$i][size]' value='{$size}'></td>
                    <td style='font-size: 0.8em'>{$status}
                        <input type='hidden' name='import[$i][exif]' value='{$exif}'>
                        <input type='hidden' name='import[$i][type]' value='{$type}'>
                    </td>
                </tr>";
                $i++;
            }
        }
        closedir($dh);
    }
    $main['pics']       = $pics;
    $main['total_size'] = $total_size;

    return $main;
}
