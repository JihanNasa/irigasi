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

   var id_user = lh.queryElement("#fc_id_user").value;
   $("select[id='fc_id_pimpinan_user']")
      .select2({
         placeholder: '-- Pilih --',
         width: '100%',
         ajax: ajax_options("/pimpinan", (params) => {
            var page = (params.page || 1);
            var queryParameters = {
               search: params.term,
               page: page,
               rowsperpage: RECSPERPAGE,
               id_user: id_user,
            }
            // Query parameters will be ?search=[term]&page=[page]
            return queryParameters;
         }),
      });


});

