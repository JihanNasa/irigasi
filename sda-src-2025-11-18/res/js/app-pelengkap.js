// bs.toast.show();
// alert(bootstrap);
lh.jQuery_onLoaded(() => {
   var sel = lh.queryElement("#fc_id_jenis_pelengkap");

   // jika `jenis pelengkap` = lainnya:
   // maka jenis_lainnya perlu diedit

   var set_stat = function (stat) {
      lh.queryElementAll("#fc_jenis_lainnya").forEach(element => {
         element.disabled = (stat != 16);
      });
   }

   lh.on(sel, "change", (e) => {
      stat = e.target.value;
      set_stat(stat);
   });

   set_stat(sel.value);
});

