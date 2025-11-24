lh.jQuery_onLoaded(() => {

    $('#modal-skema').on('show.bs.modal', function (e) {
        // Do something before the modal is shown
        // console.log('Modal is about to be shown!');
        // Example: Get the button that triggered the modal
        //   console.log(e);
        var button = $(e.relatedTarget);
        // Example: Update content based on the button
        var content = button.data('judul');
        // console.log($(this).find('.modal-title')[0]);
        $(this).find('.modal-title')[0].innerHTML = content;
        content = button.data('url');
        pdf = (content.split('.').pop() == "pdf");
        // console.log(pdf);
        epdf = $(this).find('#modal-pdf')[0];
        eimg = $(this).find('#modal-img')[0];

        // $(this).find('#modal-img')[0].style.display = (pdf ? 'none !important' : 'block !important');
        // $(this).find('#modal-pdf')[0].style.display = (pdf ? 'block !important' : 'none !important');
        // (pdf ? $(this).find('#modal-pdf')[0] : $(this).find('#modal-img')[0]).src = content;
        if (pdf) {
            epdf.src = content;
            eimg.src = "";
            epdf.style.display = 'block';
            eimg.style.display = 'none';
        } else {
            epdf.src = "";
            eimg.src = content;
            epdf.style.display = 'none';
            eimg.style.display = 'block';
        }
        // console.log($(this).find('#modal-img'));
        // alert(content);
    });

});

