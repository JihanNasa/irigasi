// bs.toast.show();
// alert(bootstrap);
lh.jQuery_onLoaded(() => {

   toastr.options = {
      "closeButton": true,
      "debug": false,
      "newestOnTop": false,
      "progressBar": false,
      "positionClass": "toast-top-center",
      "preventDuplicates": false,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "7000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
   }

   $('#fc_tugas_mulai,#fc_tugas_selesai,#fc_tanggal').datetimepicker({
      format: 'DD/MM/YYYY'
   });
   $("input[id^='fc_tanggal_']").datetimepicker({
      format: 'DD/MM/YYYY'
   });

   function checkboxForDelete(ev) {
      var checkbox = ev.target;
      var buttondelete = checkbox.parentElement.parentElement.nextElementSibling;
      buttondelete.disabled = !checkbox.checked;
   }

   lh.queryElementAll(".lh-cbfordelete").forEach((e) => {
      e['checked'] = false;
      e['onchange'] = checkboxForDelete;
   });



   var showFileImg = function (event, id_img) {
      // to display image on id_img
      if (id_img) {
         var output = document.getElementById(id_img);
         if (output) {
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function () {
               URL.revokeObjectURL(output.src) // free memory
            }
         }
      }
      // show filename
      const max_img_size = 16 * 1024 * 1024;
      var el = event.target;
      if (el.files && el.files[0].size > max_img_size) {
         el.value = "";
         alert("Ukuran file tidak boleh lebih dari " + (max_img_size / 1024 / 1024) + "MB");
         return;
      }
      var filename = el.value.split('\\').pop().split('/').pop();
      el.nextElementSibling.textContent = filename;
      el.nextElementSibling.nextElementSibling.value = filename;

   };
   lh.showFileImg = showFileImg;


   // alert(bootstrap.Toast);
   var option = { animation: true, autohide: true, };
   var toastElList = [].slice.call(document.querySelectorAll('.toast'));
   var toastList = toastElList.map((toastEl) => {
      var toast = new bootstrap.Toast(toastEl, option);
      toast.show();
      return toast;
   })

   if (lh.queryElement('#__ok_message')) {
      var el = lh.queryElement('#__ok_message');
      var msg = el.value; el.value = '';
      if (msg != '') toastr.success(msg);
   };

   if (lh.queryElement('#__error_message')) {
      var el = lh.queryElement('#__error_message');
      var msg = el.value; el.value = '';
      if (msg != '') toastr.error(msg);
   };


   function setCookie(name, value, days) {
      if (days) {
         var date = new Date();
         date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
         var expires = "; expires=" + date.toGMTString();
      } else var expires = ""; document.cookie =
         name + "=" + value + expires + "; path=/;SameSite=Lax";
   }

   // function getCookie(name) {
   //    var nameEQ = name + "=";
   //    var ca = document.cookie.split(';');
   //    for (var i = 0; i < ca.length; i++) {
   //       var c = ca[i];
   //       while (c.charAt(0) == ' ') c = c.substring(1, c.length);
   //       if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
   //    }
   //    return null;
   // }

   // menghilangkan gerakan buka tutup ketika menu sedang menutup
   var body = lh.queryElement("body");
   var bodytime = null;
   var bukatutup = function (ev) {
      if (bodytime) clearTimeout(bodytime);
      bodytime = setTimeout(() => {
         bodytime = null;
         setCookie('dpsdasidebar', body.className);
         // console.log(body.className);
      }, 1000);
   };
   lh.on(window, "resize", bukatutup);
   mpush = lh.queryElement("[data-widget='pushmenu']");
   lh.on(mpush, 'click', bukatutup);

   // setTimeout(
   //    () => {
   //       lh.queryElementAll("input.password").forEach(el => {
   //          el.type = 'password';
   //       })
   //    }, 5000);


   // mark flag as refreshed on 10 seconds
   // setTimeout(() => {
   //     lh.queryElement("#__is_Loaded").value = '0';
   // }, 10000);

   Inputmask.extendAliases({
      "indo-uang": {
         alias: "numeric",
         prefix: "",
         groupSeparator: ".",
         placeholder: "",
         autoGroup: true,
         radixPoint: ",",
         digits: 2,
         digitsOptional: true,
         clearMaskOnLostFocus: false,
         rightAlign: false,
         allowMinus: false,
      }
   });

   Inputmask.extendAliases({
      "indo-persen": {
         alias: "indo-uang",
         min: 0,
         max: 100,
      }
   });

   Inputmask.extendAliases({
      "indo-debit": {
         alias: "indo-uang",
         digits: 3,
      }
   });

   Inputmask.extendAliases({
      "indo-luas": {
         alias: "indo-debit",
         digits: 2,
      }
   });

   Inputmask({ alias: "indo-uang" }).mask(lh.queryElementAll(".lh-input-uang"));
   Inputmask({ alias: "indo-persen" }).mask(lh.queryElementAll(".lh-input-persen"));
   Inputmask({ alias: "indo-luas" }).mask(lh.queryElementAll(".lh-input-luas"));
   Inputmask({ alias: "indo-luas" }).mask(lh.queryElementAll(".lh-input-debit"));

});

