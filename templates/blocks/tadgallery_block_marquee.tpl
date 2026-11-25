<{if $block.pics|default:false}>
  <style type="text/css">
    .scroll_div {
      width: <{$block.width}>px;
      height: <{$block.height}>px;
      margin: 0 auto;
      overflow: hidden !important;
      white-space: nowrap;
    }

    .scroll_div img {
      height: <{$block.height}>px;
      margin: auto 0px;

    }

    #scroll_begin<{$block.view_csn}>, #scroll_end<{$block.view_csn}>, #scroll_begin<{$block.view_csn}> ul, #scroll_end<{$block.view_csn}> ul, #scroll_begin<{$block.view_csn}> ul li, #scroll_end<{$block.view_csn}> ul li {
      display: inline;
    }
  </style>

  <script language="javascript">
    $(function() {
      var width=$('#scrolldiv<{$block.view_csn}>').width();
      $('#scroll_div<{$block.view_csn}>').css('width',width+'px');
    });

    function ScrollImgLeft<{$block.view_csn}>(){
    var speed = '<{$block.speed}>';
    var scroll_begin = document.getElementById("scroll_begin<{$block.view_csn}>");
    var scroll_end = document.getElementById("scroll_end<{$block.view_csn}>");
    var scroll_div = document.getElementById("scroll_div<{$block.view_csn}>");
    scroll_end.innerHTML=scroll_begin.innerHTML
    // 複製出來的連結不加入燈箱分組，點選時改開啟對應的原始照片，避免同一張照片在燈箱中重複出現
    $(scroll_end).find('a[data-fancybox-group]').each(function(i){
      $(this).removeAttr('data-fancybox-group').removeClass('<{$block.fancy_class|default:''}>').on('click', function(e){
        e.preventDefault();
        $(scroll_begin).find('a[data-fancybox-group]').eq(i).trigger('click');
      });
    });
      function Marquee(){
        if(scroll_end.offsetWidth-scroll_div.scrollLeft<=0)
          scroll_div.scrollLeft-=scroll_begin.offsetWidth
        else
          scroll_div.scrollLeft++
      }
    var MyMar=setInterval(Marquee,speed)
      scroll_div.onmouseover=function() {clearInterval(MyMar)}
      scroll_div.onmouseout=function() {MyMar=setInterval(Marquee,speed)}
    }
  </script>

  <!--gundong-->
  <div id="scrolldiv<{$block.view_csn}>">

    <div id="scroll_div<{$block.view_csn}>" class="scroll_div">
      <div id="scroll_begin<{$block.view_csn}>">
        <ul style="list-style: none;">
          <{foreach from=$block.pics item=photo}>
            <li>
              <a href="<{$photo.link}>" data-photo="<{$photo.pic_url}>" data-sn="<{$photo.photo_sn}>" <{$photo.fancy_class}>>
                <img src="<{$photo.pic_url}>" alt="<{$photo.photo_title|escape}>" <{if $photo.photo_title|default:false}>title="<{$photo.photo_title|escape}>"<{/if}>>
                <span class="sr-only visually-hidden">photo-<{$photo.photo_sn}></span>
              </a>
            </li>
          <{/foreach}>
        </ul>
      </div>
      <div id="scroll_end<{$block.view_csn}>"></div>
    </div>
  </div>
  <!--gundong-->
  <script type="text/javascript">ScrollImgLeft<{$block.view_csn}>();</script>
  <{include file="$xoops_rootpath/modules/tadgallery/templates/blocks/fancybox.tpl"}>
<{/if}>