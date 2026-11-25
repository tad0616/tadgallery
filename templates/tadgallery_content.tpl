<{* 只有在瀏覽單一相簿時才顯示相簿標題、管理按鈕與說明 *}>
<{if $cate|default:false}>
<{if $cate_editable|default:false}>
  <{$cate_editable_code|default:''}>
<{/if}>

<h2 class="d-inline-block" style="margin-right:2rem;"><{$cate.title|escape}></h2>

<{if $cate.adm|default:false}>
  <a href="javascript:delete_tad_gallery_cate_func(<{$cate.csn}>)" class="btn btn-sm btn-danger" ><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>

  <a href="<{$xoops_url}>/modules/tadgallery/ajax.php?op=edit_album&csn=<{$cate.csn}>" class="btn btn-sm btn-warning fancybox fancybox.ajax editbtn" ><i class="fa fa-pencil" aria-hidden="true"></i>  <{$smarty.const._TAD_EDIT}></a>
<{/if}>

<{if $cate_editable|default:false || $cate.content|default:false}>
<div class="well card card-body bg-light m-1" id="content" style="line-height: 1.8; white-space: pre-wrap; word-break: break-all;"<{if $cate_editable|default:false}> data-type="textarea" data-mode="inline" data-name="content" data-pk="<{$cate.csn}>" data-params="{csn: <{$cate.csn}>, XOOPS_TOKEN_REQUEST: '<{$cate_editable_token|default:''|escape}>'}" data-title="<{$smarty.const._MD_TADGAL_EDIT_CATE_CONTENT}>" data-emptytext="<{$smarty.const._MD_TADGAL_EDIT_CATE_CONTENT}>"<{/if}>><{$cate.content|default:''|escape}></div>
<{/if}>
<{/if}>
