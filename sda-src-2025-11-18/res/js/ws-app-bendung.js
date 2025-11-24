lh.jQuery_onLoaded(() => {
   var URLAPI = URLPATHBASE + "/api/refs";
   var RECSPERPAGE = 25;

   var processResults = function (data, params) {
      // console.log(data);
      var jdata = data["data"];
      var more = jdata.count == RECSPERPAGE;
      results = $.map(jdata["values"], function (e) {
         return { "id": e[0], "text": e[1] };
      });
      // $("#provinsi").select2({data: results});
      return {
         "results": results,
         "pagination": { "more": more },
      };
   };

   var data_params = function (params) {
      var page = (params.page || 1);
      var queryParameters = {
         search: params.term,
         page: page,
         rowsperpage: RECSPERPAGE,
      }
      // Query parameters will be ?search=[term]&page=[page]
      return queryParameters;
   }

   var ajax_options = (url, params, process) => {
      return {
         url: URLAPI + url,
         delay: 300,
         cache: true,
         data: params || data_params,
         processResults: process || processResults,
      };
   }

   $("select[id='fc_sungai']")
      .select2({
         placeholder: '-- Pilih --',
         width: '100%',
         ajax: ajax_options("/sungai"),
      });

   $("select[id='fc_kecamatan']")
      .select2({
         placeholder: '-- Pilih --',
         width: '100%',
         ajax: ajax_options("/kecamatan",  (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               id_irigasi: id_irigasi,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });

   $("select[id='fc_desa']")
      .select2({
         placeholder: '-- Pilih --',
         width: '100%',
         ajax: ajax_options("/desa"),
      });

   $("select[id='fc_id_sumber_air']")
      .select2({
         placeholder: '-- Pilih --',
         width: '100%',
         ajax: ajax_options("/sumber"),
      });

   $("select[id='fc_id_saluran']")
      .select2({
         width: '100%',
         placeholder: '-- Pilih --',
         ajax: ajax_options("/saluran"),
      });

   $("select[id='fc_id_bangunan_rel']")
      .select2({
         width: '100%',
         placeholder: '',
         allowClear: true,
         ajax: ajax_options("/ws/bangunan"),
      });

   var id_ws = 0;
   lh.queryElementAll("select[id='fc_id_ws']").forEach(e_ws => {
      var e_masa = lh.queryElement("select[id='fc_id_masa']");
      id_ws = e_ws.value;
      if (e_masa)
      lh.on_event(e_ws, 'onchange', e => {
         id_ws = e_ws.value;
         $(e_masa).select2('trigger', 'select', {
            data: { id: "" }
         })
      });
   })

   var id_irigasi = 0;
   lh.queryElementAll("select[id='fc_id_irigasi']").forEach(e => {
      var e_masa = lh.queryElement("select[id='fc_id_masa']") || lh.queryElement("select[id='fc_q_debit']") || lh.queryElement("select[id='fc_masa_tahun']") || lh.queryElement("select[id='fc_masa_tanggal']");
      var e_bangunan = lh.queryElement("select[id='fc_id_bangunan']");
      var e_kabkota = lh.queryElement("select[id='fc_id_kabkota']");
      var e_kecamatan = lh.queryElement("select[id='fc_kecamatan']");
      var select_bangunan = function () {
         id_irigasi = e.value;
      }
      select_bangunan();
      if (e_masa)
      $(e).on("select2:select", (e) => {
         select_bangunan();
         $(e_masa).select2('trigger', 'select', {
            data: { id: "" }
         })
      });
      if (e_bangunan)
      $(e).on("select2:select", (e) => {
         select_bangunan();
         $(e_bangunan).select2('trigger', 'select', {
            data: { id: "" }
         })
      });
      if (e_kabkota)
      $(e).on("select2:select", (e) => {
         select_bangunan();
         $(e_kabkota).select2('trigger', 'select', {
            data: { id: "" }
         })
      });
      if (e_kecamatan)
      $(e).on("select2:select", (e) => {
         select_bangunan();
         $(e_kecamatan).select2('trigger', 'select', {
            data: { id: "" }
         })
      });
   });

   $("select[id='fc_id_irigasi']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         ajax: ajax_options("/ws/irigasi"),
      });

   $("select[id='fc_id_masa']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         ajax: ajax_options("/masa", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               id_bangunan: id_bangunan,
               id_irigasi: id_irigasi,
               id_ws: id_ws,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });

   $("select[id='fc_masa_tahun']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         minimumResultsForSearch: -1,
         ajax: ajax_options("/masa-tahun", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               id_irigasi: id_irigasi,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });

   $("select[id='fc_id_kabkota']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         minimumResultsForSearch: -1,
         ajax: ajax_options("/kabkota", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               id_irigasi: id_irigasi,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });

   $("select[id='fc_masa_tanggal']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         minimumResultsForSearch: -1,
         ajax: ajax_options("/masa-tanggal", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               id_irigasi: id_irigasi,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });

   var id_bangunan = 0;
   lh.queryElementAll("select[id='fc_id_bangunan']").forEach(e => {
      var e_masa = lh.queryElement("select[id='fc_id_masa']");
      var e_irigasi = lh.queryElement("select[id='fc_id_irigasi']");
      if (!e_masa || e_irigasi) return;
      var select_bangunan = function () {
         id_bangunan = e.value;
      }
      select_bangunan();
      $(e).on("select2:select", (e) => {
         select_bangunan();
         $(e_masa).select2('trigger', 'select', {
            data: { id: "" }
         })
      });
   });


   $("select[id='fc_id_bangunan']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         ajax: ajax_options("/ws/bangunan", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               id_irigasi: id_irigasi,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });

   $("select[id='fc_id_bangunan_sadap']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         ajax: ajax_options("/ws/sadap", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });

   $("select[id='fc_id_mantri']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         ajax: ajax_options("/mantri"),
      });

   $("select[id='fc_id_bendung']")
      .select2({
         width: '100%',
         placeholder: "-- Pilih --",
         ajax: ajax_options("/bendung"),
      });

   lh.queryElementAll("select[id='fc_q_debit']").forEach(eqdebit => {
      var etanggal = lh.queryElement('#fc_tanggal');
      if (!etanggal) return;
      lh.on_event(etanggal, 'onchange', (e) => {
         $(eqdebit).select2('trigger', 'select', {
            data: { id: "" }
         });
      });
   });

   $("select[id='fc_q_debit']")
      .select2({
         // width: '100%',
         placeholder: "-- Pilih --",
         // minimumResultsForSearch: Infinity,
         ajax: ajax_options("/qdebit", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               id_irigasi: id_irigasi,
               tanggal: lh.queryElement('#fc_tanggal').value,
               rowsperpage: RECSPERPAGE,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }, (data, params) => {
            // console.log(data);
            var jdata = data["data"];
            var more = jdata.count == params.page;
            results = $.map(jdata["values"], function (e) {
               return { "id": e[0], "text": e[1] };
            });
            if (params.term)
               results.push({ "id": params.term, "text": params.term });
            // $("#provinsi").select2({data: results});
            return {
               "results": results,
               "pagination": { "more": more },
            };
         }),
      });

   $("select[id^='fc_tanam_']")
   .select2({
      width: '100%',
      placeholder: "-- Pilih --",
      minimumResultsForSearch: -1,
   });
   
});

