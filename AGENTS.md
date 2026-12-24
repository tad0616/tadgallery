# AGENTS.md — Tad Gallery(tadgallery)

本檔提供給 AI 程式代理(Codex、Claude Code 等)使用。
網站層級的完整規範在 `../../CLAUDE.md`,本檔只整理本模組的重點,兩者衝突時以網站層級規範為準。

## 模組概述
- XOOPS 電子相簿模組,目錄名稱 `tadgallery`,命名空間 `XoopsModules\Tadgallery`
- 必須同時相容 XOOPS 2.5.x 與 2.7.x、PHP 8.3~8.5、Smarty 3/4/5
- 相依 `modules/tadtools/`(`XoopsModules\Tadtools\Utility` 等),共用功能先查 tadtools,不要自己重寫
- 開發環境:Windows + UniServerZ,終端機使用 PowerShell;本機網址 `http://localhost/modules/tadgallery/`

## 目錄重點
| 路徑 | 說明 |
|------|------|
| `xoops_version.php` | 模組定義(資料表 `tad_gallery`、`tad_gallery_cate`、區塊、模板、設定) |
| `header.php`、`function.php`、`interface.php` | 前台共用載入;上傳路徑常數 `_TADGAL_UP_FILE_DIR` 等定義在 `function.php` |
| `index.php`、`view.php`、`uploads.php`、`save.php`、`ajax*.php` | 前台入口頁面 |
| `admin/` | 後台頁面(`main.php` 為相簿管理) |
| `class/Tadgallery.php` | 相簿與照片查詢主類別(`get_albums()`、`get_photos()` 等) |
| `class/Tools.php` | 共用靜態方法(權限檢查 `chk_cate_power()`、圖片網址 `get_pic_url()` 等) |
| `class/Update.php` | 模組升級用的檢查與 `ALTER TABLE` 程式,由 `include/onUpdate.php` 呼叫 |
| `class/` 其他子目錄 | 內含第三方 JS 套件(pannellum、bxslider 等),不要手動改寫 |
| `blocks/`、`templates/blocks/` | 區塊程式與區塊模板 |
| `templates/` | 前台與後台 Smarty 模板 |
| `language/tchinese_utf8/`、`language/english/` | 語言常數檔 |
| `sql/mysql.sql` | 建表 SQL |
| `preloads/autoloader.php` | 類別自動載入 |
| `README` | 更新記錄(無副檔名,CRLF) |

上傳檔案存放於網站根目錄的 `uploads/tadgallery/`,不要修改或提交該目錄內容。

## 開發規則摘要
- 請求參數使用 `Xmf\Request`,不要直接讀 `$_GET`、`$_POST`、`$_REQUEST`
- 原生 SQL:資料表用 `$xoopsDB->prefix()`,字串用 `quoteString()`,數值 `(int)` 轉型
- 表單產生並驗證 `$GLOBALS['xoopsSecurity']` token;後台頁面需權限檢查
- `class/`、`include/` 內的 PHP 檔開頭加 `defined('XOOPS_ROOT_PATH') || exit('Restricted access');`
- 前台文字放進語言檔,新增常數時 `tchinese_utf8` 與 `english` 同步補上
- 模板一律 `|escape`、可能不存在的變數加 `|default:''`,CSS/JS 大括號包 `{literal}`
- 前台使用 Bootstrap 5 class;修改既有模板發現舊版 class 時先提醒,不要擅自全面改寫
- PHP 8.2+ 寫法:宣告所有類別屬性、可為 null 的參數寫 `?type`、不用 `${var}` 插值
- 檔案上傳必須檢查副檔名與 MIME,不可信任使用者提供的檔名
- 程式碼註解使用繁體中文,識別字使用英文;檔案使用 UTF-8(無 BOM)

## 資料表異動流程
1. 更新 `sql/mysql.sql`
2. 在 `xoops_version.php` 提高版本號(同步 `README`)
3. 在 `class/Update.php` 新增 `chk_chkN()` / `go_updateN()`(先檢查欄位是否存在),
   並在 `include/onUpdate.php` 的 `xoops_module_update_tadgallery()` 呼叫
4. 不要刪除既有欄位,除非明確要求

## 驗證
```powershell
# 語法檢查(8.3 與 8.5 各一次)
C:\Users\tad\tn\UniServerZ\core\php83\php.exe -l path\to\file.php
C:\Users\tad\tn\UniServerZ\core\php85\php.exe -l path\to\file.php
```
- 修改功能後要實際開頁面確認(前台 `index.php`、`view.php`,後台 `admin/main.php`),不能只看語法檢查通過
- 修改模板後在 XOOPS 2.5.x 與 2.7.x 各載入一次,確認沒有 Smarty 錯誤或警告

## README 更新記錄
- 功能調整要記在 `README` 最上方,格式沿用既有內容(`1.項目`,句點後不加空格)
- 目前最新版本 `Tad Gallery 5.0` 已釋出;要新增記錄時先詢問是否開新版本號,不要自行升版

## 禁止事項
- 不要修改 XOOPS 核心(網站根目錄的 `/class/`、`/include/`、`/kernel/`、`/modules/system/`)
- 不要讀取或提交 `mainfile.php`、`xoops_data/`、`uploads/`
- 不要建立 `.bak`、`.old`、`test.php` 等暫存檔
- 不要自動 `git push`、`git reset --hard`、`git push --force`
- commit 訊息使用繁體中文
