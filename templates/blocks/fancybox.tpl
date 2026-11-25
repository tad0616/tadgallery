<{* 區塊照片以 FancyBox 顯示時，在說明列補上「詳細內容」連結 *}>
<script>
  $(function(){
    $(document).on('afterShow', function(){
      var el = $.fancybox.current ? $.fancybox.current.element : null;
      if (!el || !el.hasClass('<{$block.fancy_class|default:''}>')) return;
      var $title = $('.fancybox-title .child').length ? $('.fancybox-title .child') : $('.fancybox-title');
      if ($title.find('.tg-view-link').length) return;
      var sn = parseInt(el.data('sn'), 10);
      $title.append(' ', $('<a>', {'class': 'tg-view-link', href: '<{$xoops_url}>/modules/tadgallery/view.php?sn=' + sn + '#photo' + sn, target: '_blank', text: '<{$smarty.const._MB_TADGAL_VIEW_PHOTO|escape:'javascript'}>', css: {color: 'inherit', textDecoration: 'underline'}}));
    });
  });
</script>
