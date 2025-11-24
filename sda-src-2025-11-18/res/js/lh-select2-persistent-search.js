// bs.toast.show();
// alert(bootstrap);
lh.jQuery_onLoaded(() => {

    var isMobile = lh.isMobileBrowser();
    // luk: preserving select2 last-search
    // source: https://stackoverflow.com/questions/33530461/select2-how-to-persist-search-term
    $(document).on('select2:closing','.select2-hidden-accessible',function(){
        $(this).data('kmselect2LastSearch',$('.select2-search__field').val());
    });

    $(document).on('select2:open','.select2-hidden-accessible',function(){
        // $('.select2-search__field').focus();
        if (!isMobile)
            document.querySelector('.select2-search__field').focus();
        if (typeof $(this).data('kmselect2LastSearch')=='undefined') {
            return;
        }
        var prevValue = $(this).data('kmselect2LastSearch');
        if ( prevValue != '' ) {
            $('.select2-search__field').val(prevValue).trigger('keydown').trigger('input');
        }
    });
    
});
