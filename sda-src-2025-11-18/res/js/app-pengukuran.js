// bs.toast.show();
// alert(bootstrap);
lh.jQuery_onLoaded(() => {
   var sel = lh.queryElement("#fc_status");

   // untuk status sesuai dengan:
   // Normal
   // Pintu Tertutup
   // Tidak Diukur

   var set_stat = function (stat) {
      lh.queryElementAll("#fc_tinggi_air,#fc_debit").forEach(element => {
         element.disabled = (stat != 0);
      });
   }

   lh.on(sel, "change", (e) => {
      stat = e.target.selectedIndex;
      set_stat(stat);
   });

   set_stat(sel.selectedIndex);
});

