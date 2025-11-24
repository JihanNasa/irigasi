// bs.toast.show();
// alert(bootstrap);
lh.jQuery_onLoaded(() => {
   //Setting the range of dates
   var tg1 = $("#fc_tanggal_awal_1");
   var tg2 = $("#fc_tanggal_awal_2");
   var tg3 = $("#fc_tanggal_awal_3");
   var tg4 = $("#fc_tanggal_akhir_3");
   // var eTahun = lh.queryElement('#fc_periode_tahun');


   var min_date = function () {
      var d = tg1.datetimepicker('date');
      var d2 = tg2.datetimepicker('date');
      var d3 = tg3.datetimepicker('date');
      if (d) {
         tg2.datetimepicker('minDate', d.clone().add(1, 'M'))
         if (d2)
            tg3.datetimepicker('minDate', d2.clone().add(1, 'M'));
         if (d3)
            tg4.datetimepicker('minDate', d3.clone().add(1, 'M'));
         var dy = d.clone().add(1, 'Y');
         tg4.datetimepicker('maxDate',(new Date(dy.year(),dy.month(),0)));
         //  d.clone().add(1, 'Y').subtract(d.clone().date(),'d')
      }
   }

   min_date();
   tg1.on("change.datetimepicker", function (e) {
      if (!e.date) return;
      min_date();
   });
   tg2.on("change.datetimepicker", function (e) {
      if (!e.date) return;
      min_date();
   });
   tg3.on("change.datetimepicker", function (e) {
      if (!e.date) return;
      min_date();
   });
});

