<?php
//global.php
require_once __DIR__ . '/global.php';

define('_MB_TADGAL_BLOCK_ALL', '全部相簿');
define('_MB_TADGAL_BLOCK_SHOWNUM', '顯示相片數：');
define('_MB_TADGAL_BLOCK_SHOWCATE', '顯示相簿：');
define('_MB_TADGAL_BLOCK_SORTBY', '排序依據：');
define('_MB_TADGAL_BLOCK_SORTBY_MODE1', '時間');
define('_MB_TADGAL_BLOCK_SORTBY_MODE2', '熱門');
define('_MB_TADGAL_BLOCK_SORTBY_MODE3', '隨機');
define('_MB_TADGAL_BLOCK_SORTBY_MODE4', '原排序');
define('_MB_TADGAL_BLOCK_SORT', '排序方式：');
define('_MB_TADGAL_BLOCK_SORT_NORMAL', '遞增（由小到大，由舊到新）');
define('_MB_TADGAL_BLOCK_SORT_DESC', '遞減（由大到小，由新到舊）');
define('_MB_TADGAL_BLOCK_THUMB', '縮圖種類：');
define('_MB_TADGAL_BLOCK_THUMB_S', '小型縮圖');
define('_MB_TADGAL_BLOCK_THUMB_M', '中型縮圖');
define('_MB_TADGAL_BLOCK_WIDTH', '區塊寬度：');
define('_MB_TADGAL_BLOCK_HEIGHT', '區塊高度：');
define('_MB_TADGAL_BLOCK_SHOW_TYPE', '是否只篩選出精選圖片？');
define('_MB_TADGAL_BLOCK_SHOW_ALL', '否，秀出所有圖片');
define('_MB_TADGAL_BLOCK_ONLY_GOOD', '是，只秀出精選圖片');
define('_MB_TADGAL_BLOCK_COLS', '一行幾張縮圖？');
define('_MB_TADGAL_BLOCK_COLS_DESC', '（僅用於垂直模式）');
define('_MB_TADGAL_BLOCK_SHOW_TEXT', '是否秀出文字？');
define('_MB_TADGAL_BLOCK_SHOW_TEXT_Y', '是');
define('_MB_TADGAL_BLOCK_SHOW_TEXT_N', '否');
define('_MB_TADGAL_BLOCK_TEXT_CSS', '文字的CSS設定');
define('_MB_TADGAL_BLOCK_THUMB_SPACE', '縮圖四周的間距：');
define('_MB_TADGAL_BLOCK_THUMB_WIDTH', '縮圖統一寬度：');
define('_MB_TADGAL_BLOCK_THUMB_HEIGHT', '高度');

define('_MB_TADGAL_GOOD_MOVE_DIRECTION', '移動方向：');
define('_MB_TADGAL_GOOD_MOVE_DIRECTION_OPT1', '<font style="font-size: 1.25em">↑</font>');
define('_MB_TADGAL_GOOD_MOVE_DIRECTION_OPT2', '<font style="font-size: 1.25em">↓</font>');
define('_MB_TADGAL_GOOD_MOVE_SPEED', '移動速度');

define('_MB_TADGAL_RE_EDIT_BITEM0', '秀出回應數：');
define('_MB_TADGAL_RE_EDIT_BITEM2', '回應是否秀出原相片名稱及作者：');
define('_MB_TADGAL_RE_EDIT_BITEM2_OPT1', '不需要');
define('_MB_TADGAL_RE_EDIT_BITEM2_OPT2', '是');
define('_MB_TADGAL_RE_EDIT_BITEM3', '回應呈現方式：');
define('_MB_TADGAL_RE_EDIT_BITEM3_OPT1', '只秀出一行（太長隱藏）');
define('_MB_TADGAL_RE_EDIT_BITEM3_OPT2', '完整呈現（太長換行）');

define('_MB_TADGAL_GOOD_MOVE_DIRECTION_OPT3', '<font style="font-size: 1em">↑↓</font>');
define('_MB_TADGAL_GOOD_MOVE_DIRECTION_OPT4', '<font style="font-size: 1em">←→</font>');
define('_MB_TADGAL_MOVE_NUM', '每次移動數量：');
define('_MB_TADGAL_MOVE_NUM_DESC', '（填 0 則自動判斷）');
define('_MB_TADGAL_SHOW_TIME', '停留顯示時間：');

define('_MB_TADGAL_MS', '毫秒（1000毫秒=1秒）');

define('_MB_TADGAL_BLOCK_CATE_SHOWNUM', '顯示相簿數：');
define('_MB_TADGAL_BLOCK_DISPLAY_MODE', '相簿呈現模式：');
define('_MB_TADGAL_BLOCK_DISPLAY_MODE1', '秀出相簿名稱列表');
define('_MB_TADGAL_BLOCK_DISPLAY_MODE2', '秀出相簿縮圖');
define('_MB_TADGAL_BLOCK_DISPLAY_MODE3', '秀出相簿縮圖及相簿說明');
define('_MB_TADGAL_BLOCK_TEXT_NUM', '相簿說明字數');
define('_MB_TADGAL_BLOCK_TEXT_NUM_DESC', '（僅相簿呈現模式為「秀出相簿縮圖及相簿說明」時有效）');
define('_MB_TADGAL_BLOCK_ONLY_HAVE_CONTENT', '僅秀出有說明內容的相簿');

define('_MB_TADGAL_BLOCK_INCLUDE_SUB_ALBUMS', '包含底下子相簿');
define('_MB_TADGAL_BLOCK_SHOW_FANCYBOX', '點擊照片時，是否開在燈箱效果中？（選否會直連到該照片）');

define('_MB_TADGAL_VIEW_PHOTO', '詳細內容');
define('_MB_TADGAL_BLOCK_BGSIZE', '顯示模式');
define('_MB_TADGAL_BLOCK_BGSIZE_CONTAIN', '完整圖片');
define('_MB_TADGAL_BLOCK_BGSIZE_COVER', '填滿圖框');
define('_MB_TADGAL_BLOCK_BOOTSTRAP_COL', '一排顯示幾個（僅「秀出相簿縮圖」模式下有效）');
define('_MB_TADGAL_POST_BY', '上傳者：%s');
define('_MB_TADGAL_PHOTO_ALT', '照片 %s');
