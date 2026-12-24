<{include file="db:tadgallery_list_header.tpl"}>

<!--相片-->
<h2 style="display:none;">List Photos</h2>
<{if $photo|default:false}>
    <div id="tg_container">
        <{foreach from=$photo item=pic}>
            <div class='PhotoCate' id="PhotoCate_<{$pic.sn}>">
            <{if $pic.is360|default:false}>
                <a class='Photo360' href="360.php?sn=<{$pic.sn}>&file=<{$pic.photo_l}>" id="item_photo_<{$pic.sn}>" title="<{$pic.sn}>"  data-author="<{$pic.author}>">
                    <div style="width:125px; height:100px; background: white url('<{$pic.photo_m}>') no-repeat center center; cursor: pointer; margin: 0px auto; background-size: cover;" class="show_photo">
                        <span class="fa-stack">
                            <i class="fa fa-circle fa-stack-2x"></i>
                            <i class="fa fa-street-view fa-stack-1x fa-inverse"></i>
                        </span>
                    </div>
            <{else}>
                <a class="Photo" id="item_photo_<{$pic.sn}>" title="<{$pic.sn}>" data-gallery="tg_album" data-sn="<{$pic.sn}>" data-alt="<{if $pic.title|default:false}><{$pic.title|escape}><{else}>photo <{$pic.sn}><{/if}>" data-title="<{if $pic.title|default:false}><{$pic.title|escape|escape}> - <{/if}>post by <{$pic.author|escape}> &lt;a href='view.php?sn=<{$pic.sn|intval}>#photo<{$pic.sn|intval}>' target='_blank' style='color:inherit;text-decoration:underline;'&gt;<{$smarty.const._MD_TADGAL_VIEW_PHOTO|escape|escape}>&lt;/a&gt;" data-photo="<{$pic.photo_l}>" data-author="<{$pic.author}>"  alt="<{$pic.author}>" href="<{$pic.photo_l}>">
                    <div style="width:125px; height:100px; background: white url('<{$pic.photo_s}>') no-repeat center center; cursor: pointer; margin: 0px auto; background-size: cover;" class="show_photo"><span class="sr-only visually-hidden">photo-<{$pic.sn}></span>
                    </div>
            <{/if}>

                <div class="pic_title2"><{$pic.title|escape}></div>
                <span class="sr-only visually-hidden">photo:<{$pic.sn}></span>
            </a>
            <{if $pic.photo_del|default:false}>
                <button onclick="javascript:delete_tad_gallery_func(<{$pic.sn}>)" class="btn btn-sm btn-danger" style="position:absolute;bottom:2px;left:2px;display:none;"><i class="fa fa-trash" aria-hidden="true"></i></button>
            <{/if}>

            <{if $pic.photo_edit|default:false}>
                <a href="ajax.php?op=edit_photo&sn=<{$pic.sn}>" class="btn btn-sm btn-warning editbtn" data-type="ajax" style="position:absolute;bottom:2px;right:2px;display:none;"><i class="fa fa-pencil" aria-hidden="true"></i></a>
            <{/if}>
            </div>
        <{/foreach}>
    </div>

    <div class="clearfix"></div>

    <div class="bar">
      <{$bar|default:''}>
    </div>


    <script>
        $(function(){
            $('.Photo360').colorbox({rel:'group', iframe:true, width:"90%", height:"90%", maxWidth:'100%', maxHeight:'100%', title: function(){
                // 姓名由會員自行填寫，先轉成純文字，避免在說明列被當成 HTML
                var author = $('<div>').text($(this).attr('data-author') || '').html();
                var sn = $(this).attr('title');
                return '<a href="view.php?sn=' + sn + '#photo' + sn + '" target="_blank"><{$smarty.const._MD_TADGAL_VIEW_PHOTO}></a> post by '+ author;
            }});
        });

        function delete_tad_gallery_func(sn){
            var sure = window.confirm('<{$smarty.const._TAD_DEL_CONFIRM}>');
            if (!sure)  return;
            //location.href="ajax.php?op=delete_tad_gallery&sn=" + sn;
            $.post("ajax.php", { op: "delete_tad_gallery", sn: sn, XOOPS_TOKEN_REQUEST: "<{$tg_token|default:''|escape:'javascript'}>" },
                function(data) {
                $('#PhotoCate_'+sn).remove();
            });
        }

    </script>


<{elseif $csn}>
    <div class="alert alert-danger">
        <{$smarty.const._MD_TADGAL_EMPTY|sprintf:$csn}>
    </div>
<{/if}>