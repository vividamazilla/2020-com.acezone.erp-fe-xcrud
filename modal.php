<link href="./assets/css/font-awesome.min.css" rel="stylesheet">
<style>
#iframe{
    width: 100%;
    height: 85vh;
}
</style>
<script>
function modal(href) {
    jQuery('#dialog').dialog({
        width: "95%",
        show: {
            effect: 'slide',
            complete: function() {
                console.log('animation complete');
            }
        },
        open: function(event, ui) {
            //alert('<?php print 'https://' . $_SERVER['HTTP_HOST'] . '/'; ?>');//href + '&modal=1');
            jQuery('#iframe').attr('src', '<?php print ((isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . '/'; ?>' + href + '&modal=1');
            jQuery('#iframe').style.height = iframe.contentWindow.document.documentElement.scrollHeight + 'px';

        }
    });
}
function resize(iframe) {
    iframe.style.height = iframe.contentWindow.document.documentElement.scrollHeight + 'px';
}
</script>
<div id="dialog" style="width: 95%; display: none;">
    <iframe id="iframe" src="" style="border: 0;" onload_="resize(this)"></iframe>
</div>
