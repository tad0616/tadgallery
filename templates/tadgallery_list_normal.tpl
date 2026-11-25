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
                <a class="Photo" id="item_photo_<{$pic.sn}>" title="<{$pic.sn}>" data-fancybox-group="tg_album" data-sn="<{$pic.sn}>" data-alt="<{if $pic.title|default:false}><{$pic.title|escape}><{else}>photo <{$pic.sn}><{/if}>" data-fancybox-title="<{if $pic.title|default:false}><{$pic.title|escape}> - <{/if}>post by <{$pic.author}>" data-photo="<{$pic.photo_l}>" data-author="<{$pic.author}>"  alt="<{$pic.author}>" href="<{$pic.photo_l}>">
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
                <button href="ajax.php?op=edit_photo&sn=<{$pic.sn}>" class="btn btn-sm btn-warning fancybox fancybox.ajax editbtn" style="position:absolute;bottom:2px;right:2px;display:none;"><i class="fa fa-pencil" aria-hidden="true"></i></button>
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
            // 相簿照片以 FancyBox 顯示（同相簿可連續切換），在說明列補上「觀看相片」連結
            $(document).on('afterShow', function(){
                var el = $.fancybox.current ? $.fancybox.current.element : null;
                if (!el || !el.hasClass('Photo')) return;
                var sn = parseInt(el.data('sn'), 10);
                var $title = $('.fancybox-title .child').length ? $('.fancybox-title .child') : $('.fancybox-title');
                $title.append(' ', $('<a>', {href: 'view.php?sn=' + sn + '#photo' + sn, target: '_blank', text: '<{$smarty.const._MD_TADGAL_VIEW_PHOTO|escape:'javascript'}>', css: {color: 'inherit', textDecoration: 'underline'}}));
            });

            $('.Photo360').colorbox({rel:'group', iframe:true, width:"90%", height:"90%", maxWidth:'100%', maxHeight:'100%', title: function(){
                var author= $(this).data('author');
                var sn = $(this).attr('title');
                return '<a href="view.php?sn=' + sn + '#photo' + sn + '" target="_blank"><{$smarty.const._MD_TADGAL_VIEW_PHOTO}></a> post by '+ author;
            }});

            $(".editbtn").fancybox({
            afterClose: function() {
                location.reload();
            }
            });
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