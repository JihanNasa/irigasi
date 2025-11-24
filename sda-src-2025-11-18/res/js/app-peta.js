lh.jQuery_onLoaded(() => {

   var URLSHP = URLPATHBASE + "/res/uploads/shp/";
   var URLINFOBANGUNAN = URLPATHBASE + "/api/refs/info-bangunan/";
   var MINZOOMKAB = 5; // skala: 300 km
   var MINZOOMKEC = 10; // skala: 10 km
   var MINZOOM = 13; // skala: 1 km
   var map = L.map('world-map', { center: new L.LatLng(-6.893666992566331, 107.65042853110914), zoom: 8 });//.setView({ lon: 113.921327, lat: -0.789275 }, 13);

   // var OpenStreetMap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
   //   minZoom: 0,
   //   maxZoom: 19,
   //   attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
   // });

   // var googleStreets = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
   //   maxZoom: 20,
   //   subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
   //   attribution: 'GoogleStreet contributors'
   // });

   // var googleHybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
   //   maxZoom: 20,
   //   subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
   //   attribution: 'GoogleHybridMap contributors'
   // });

   var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
      maxZoom: 20,
      subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
      attribution: 'GoogleSat contributors'
   });

   // var googleTerrain = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
   //   maxZoom: 20,
   //   subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
   //   attribution: 'GoogleTerrain contributors'
   // });

   var Esri_WorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
   });

   var feature_saluran = function popUp(f, l) {
      var out = [];
      if (f.properties) {
         out.push("<table>");
         out.push("<tr><td>Saluran</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["nama"] || f.properties["Saluran"] || f.properties["Name"] || f.properties["n_di"]) + "</td></tr>");
         out.push("<tr><td>Nomenklatur</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["nomenklatu"]) + "</td></tr>");
         out.push("<tr><td>Panjang</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties[""]) + "</td></tr>");
         out.push("<tr><td>Kondisi</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["Kondisi"] || f.properties["KONDISI"] || f.properties["kondisi"]) + "</td></tr>");
         out.push("<tr><td>Foto</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties[""]) + "</td></tr>");
         out.push("</table>");

         // out.push("------<br />");
         // if (f.properties) {
         //   for (var key in f.properties) {
         //     out.push(key + ": " + f.properties[key] + "<br />");
         //   }
         // }
         l.bindPopup(out.join(""));
      }
   }

   var feature_bangunan = async function popUp(f, l) {
      l.on("click", (e) => {
         var out = [];
         if (l._popup != undefined) {
            l.unbindPopup();
         }
         if (!isFinite(l._latlng.lat) || !isFinite(l._latlng.lng)) {
            out.push("shp error!");
            out.push("=====================");
            out.push("coordinates" + ": " + f.geometry.coordinates);
            if (f.properties) {
               for (var key in f.properties) {
                  out.push(key + ": " + f.properties[key]);
               }
            }
            alert(out.join("\n"));
            // console.log(f);
            return
         }
         //display a placeholder popup
         var nomenklatur = (f.properties["nomenklatu"] || f.properties["Nomenklatu"] || f.properties["NOMENKLATU"] || f.properties["Name"] || f.properties["NAMA_BANGU"]);
         var pop = L.popup({ offset: L.point(0, -24), maxWidth: 600 }).setLatLng(l._latlng).setContent('Loading...').openOn(map);
         var jsonpop = (json) => {
            // console.log(json);
            out.push("<table style='font-size:120%;'>");
            if (data= json.data) {
               out.push("<tr><td rowspan='4'/><img src='"+URLPATHBASE+data[7]+"' width='100px' /></td><td rowspan='4'>&nbsp;</td><td>Nama Bangunan</td><td>&nbsp;:&nbsp;</td><td>" + data[3] + "</td></tr>");
               out.push("<tr><td>Nomenklatur</td><td>&nbsp;:&nbsp;</td><td>" + data[2] + "</td></tr>");
               out.push("<tr><td>Jumlah Pintu</td><td>&nbsp;:&nbsp;</td><td>" + data[4] + "</td></tr>");
               out.push("<tr><td>Kondisi</td><td>&nbsp;:&nbsp;</td><td>" + data[5] + "</td></tr>");
               if (data[1] == 1) {
                  // out.push("<tr><td colspan='5'><table>")
                  out.push("<tr><td>Debit Tersedia</td><td>&nbsp;:&nbsp;</td><td>" + data[8] + "</td></tr>");
                  // out.push("<tr><td>Daerah Irigasi</td><td>&nbsp;:&nbsp;</td><td>" + data[11] + "</td></tr>");
                  out.push("<tr><td>Debit Diperlukan</td><td>&nbsp;:&nbsp;</td><td>" + data[9] + "</td></tr>");
                  out.push("<tr><td>Faktor K</td><td>&nbsp;:&nbsp;</td><td>" + data[10] + "</td></tr>");
                  out.push("<tr><td>Skema</td><td>&nbsp;:&nbsp;</td><td><a href='"+URLPATHBASE+data[12]+"' target='_blank'>Bangunan</a> <a href='"+URLPATHBASE+data[13]+"' target='_blank'>Jaringan</a></td></tr>");
                  // out.push("</table></td></tr>");
               }
               // out.push("<tr><td>Foto</td><td>&nbsp;:&nbsp;</td><td>"+ (f.properties[""])  +"</td></tr>");
            } else {
               out.push("<tr><td>Nama Bangunan</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["nama"] || f.properties["Bangunan"] || f.properties["NAMA_BANGU"] || f.properties["n_aset"] || f.properties["Name"]) + "</td></tr>");
               out.push("<tr><td>Nomenklatur</td><td>&nbsp;:&nbsp;</td><td>" + nomenklatur + "</td></tr>");
               out.push("<tr><td>Jumlah Pintu</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["Pintu"] || f.properties["jml_pintu"] || f.properties["JML_PINTU"] || f.properties["jmh_pintu"]) + "</td></tr>");
               out.push("<tr><td>Kondisi</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["Kondisi"] || f.properties["KONDISI_BG"] || f.properties["kondisi"]) + "</td></tr>");
               out.push("<tr><td>Foto</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties[""]) + "</td></tr>");
            }
            out.push("</table>");
            // l.bindPopup(out.join(""));
            pop.setContent(out.join(""));
            pop.update();
         };
         fetch(URLINFOBANGUNAN + "?nomenklatur=" + nomenklatur).then((response) => {
            // console.log(URLINFOBANGUNAN + "?nomenklatur=" + nomenklatur);
            // map.closePopup();
            response.ok && response.json().then(jsonpop).catch(jsonpop);
         });
      });
   }
   var feature_lahan = function popUp(f, l) {
      var out = [];
      if (f.properties) {
         out.push("<table>");
         out.push("<tr><td>Nama DI</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["Nama"] || f.properties["Name"]) + "</td></tr>");
         out.push("<tr><td>Luas</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties["Luas"] || f.properties["Luas_Ha"]) + "</td></tr>");
         // out.push("<tr><td>IKSI</td><td>&nbsp;:&nbsp;</td><td>"+ (f.properties[""]) +"</td></tr>");
         // out.push("<tr><td>Konjar</td><td>&nbsp;:&nbsp;</td><td>"+ (f.properties[""])  +"</td></tr>");
         out.push("<tr><td>Terakhir Rehab</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties[""]) + "</td></tr>");
         out.push("<tr><td>Distribusi Air</td><td>&nbsp;:&nbsp;</td><td>" + (f.properties[""]) + "</td></tr>");
         out.push("</table>");

         // out.push("------<br />");
         // if (f.properties) {
         //   for (var key in f.properties) {
         //     out.push(key + ": " + f.properties[key] + "<br />");
         //   }
         // }
         l.bindPopup(out.join(""));
      }
   }

   shpdir = {
      "WS Ciliwung Cisadane": ["Cihoe_saluran", "Cihoe_bangunan", "Sawah_Fungsional_Cihoe"],
      "WS Cimanuk Cisanggarung": ["Saluran DI. Cikamangi", "Bangunan DI. Cikamangi", "Sawah Fungsional Cikamangi"],
      "WS Cisadea Cibareno": ["Saluran_DI_Cimandiri", "Bangunan_DI_Cimandiri", "Sawah Fungsional Cimandiri"],
      "WS Citanduy": ["Saluran_kanan_Cikembang", "Saluran_kiri_Cikembang", "Bangunan_kanan_Cikembang", "Bangunan_kiri_Cikembang", "Sawah Fungsional Cikembang"],
      "WS Citarum": ["Saluran_CHR", "Bangunan_CHR", "Sawah Fungsional Ciherang"],
      "WS Ciwulan Cilaki": ["Saluran Cipaleubuh", "Bangunan Cipaleubuh", "Sawah Fungsional Cipalebuh"],
   };

   groupedOverlays = {};
   for (var n in shpdir) {
      var d = {};
      for (var i in shpdir[n]) {
         var m = shpdir[n][i];
         // d[m] = L.Shapefile(URLSHP + n + '/' + m + ".zip", { onEachFeature: feature_popup, style: (m.indexOf('aluran') > 0 ? (feature) => {return {'color': 'red'}} : null) } );
         var j = (m.indexOf('aluran') > 0 ? feature_saluran : m.indexOf('angunan') > 0 ? feature_bangunan : feature_lahan);
         d[m] = L.geoJson({ features: [] }, { onEachFeature: j, style: (m.indexOf('aluran') > 0 ? (feature) => { return { 'color': 'red' } } : null) });

         ((x) => {
            shp(URLSHP + n + '/' + m + ".zip").then(function (data) {
               x.addData(data);
            });
         })(d[m]);
      }
      groupedOverlays[n] = d;
      // console.log(d);
   }

   // alert(Bangunan_DI_Cimandiri);

   // var irigasi = L.WMS.source("https://geoserver.jabarprov.go.id/geoserver/basis_data_dbmpr/wms", {
   //   version: "1.1.1",
   //   layers: 'basis_data_dbmpr:sektoral_irigasi_ln',
   //   format: 'image/png',
   //   transparent: true,
   //   tiled: false,
   //   // parseFeatureInfo: (result, url) => { return bhumiParseFeatureInfo(result, url); },
   //   info_format: 'application/json',
   //   //propertyName: 'NUMERIKID,PENGGUNAAN,NIB,TIPEHAK,TAHUN,LUAS,LUASPETA'
   // });


   var baseMaps = {
      "Esri WorldImagery": Esri_WorldImagery,
      // "Google Hybrid": googleHybrid,
      // "Google Streets": googleStreets,
      // "Google Sat": googleSat,
      // "Google Terrain": googleTerrain,
   };

   // var overlays = {
   //   "Bangunan DI Cimandiri": Bangunan_DI_Cimandiri,
   //   "Saluran DI Cimandiri": Saluran_DI_Cimandiri,
   //   "Sawah Fungsional Cimandiri": Sawah_Fungsional_Cimandiri,
   //   // "Sektor Irigasi": irigasi.getLayer("basis_data_dbmpr:sektoral_irigasi_ln"),
   //   // "Shat": shatTanah,
   //   // "Lokasi": lokasi,
   //   // "Land_Cover_2020": Land_Cover_2020,
   //   // "Deforestasi_2003_2019": Deforestasi_2003_2019,
   // };

   //  L.control.layers(baseMaps, overlays).addTo(map);
   var options = {
      // Make the "Landmarks" group exclusive (use radio inputs)
      exclusiveGroups: [],
      // Show a checkbox next to non-exclusive group labels for toggling all
      groupCheckboxes: true
   };

   map.addControl(L.control.groupedLayers(baseMaps, groupedOverlays, options));
   L.control.scale({ position: 'bottomright', imperial: false }).addTo(map);
   baseMaps['Esri WorldImagery'].addTo(map);
   // map.data.setStyle({strokeColor: "#0000FF"});

   //overlays["Bangunan DI Cimandiri"].addTo(map);

   // Generate popup content based on layer type
   // - Returns HTML string, or null if unknown object
   var getPopupContent = function (layer) {
      // Circle - lat/long, radius
      if (layer instanceof L.Circle) {
         var center = layer.getLatLng(),
            radius = layer.getRadius();
         return "Center: " + strLatLng(center) + "<br />"
            + "Radius: " + Math.round(radius, 2) + " m";
         // Rectangle/Polygon - area
      } else if (layer instanceof L.Polygon) {
         var latlngs = layer._defaultShape ? layer._defaultShape() : layer.getLatLngs(),
            area = L.GeometryUtil.geodesicArea(latlngs);
         return "Area: " + L.GeometryUtil.readableArea(area, true);
         // Polyline - distance
      } else if (layer instanceof L.Polyline) {
         var latlngs = layer._defaultShape ? layer._defaultShape() : layer.getLatLngs(),
            distance = 0;
         if (latlngs.length < 2) {
            return "Distance: N/A";
         } else {
            for (var i = 0; i < latlngs.length - 1; i++) {
               distance += latlngs[i].distanceTo(latlngs[i + 1]);
            }
            return "Distance: " + Math.round(distance, 2) + " m";
         }
         // Marker - add lat/long
      } else if (layer instanceof L.Marker || layer instanceof L.CircleMarker) {
         return strLatLng(layer.getLatLng());
      }
      return null;
   };

   // FeatureGroup is to store editable layers
   var drawnItems = new L.FeatureGroup();
   map.addLayer(drawnItems);
   var drawControl = new L.Control.Draw({
      edit: {
         featureGroup: drawnItems
      }
   });
   map.addControl(drawControl);
   map.on(L.Draw.Event.CREATED, function (event) {
      var layer = event.layer;
      var content = getPopupContent(layer);
      if (content !== null) {
         layer.bindPopup(content);
      }
      drawnItems.addLayer(layer);
   });

   var strLatLng = function (latlng) {
      console.log(latlng);
      // alert("test");
      return latlng.lat + ", " + latlng.lng;
   }

   map.addControl(new L.Control.Search({
      url: 'https://nominatim.openstreetmap.org/search?format=json&q={s}',
      jsonpParam: 'json_callback',
      propertyName: 'display_name',
      propertyLoc: ['lat', 'lon'],
      marker: L.circleMarker([0, 0], { radius: 30 }),
      autoCollapse: true,
      autoType: false,
      minLength: 2,
      textErr: 'Wilayah tidak ada',
      textCancel: 'Batal',
      textPlaceholder: 'Cari wilayah...',
      moveToLocation: function (latlng, title, map) {
         map.setView(latlng, map.getZoom() < MINZOOM ? MINZOOM : map.getZoom(), {
            "animate": true,
            "pan": {
               "duration": 0.5
            }
         });                         // pan & zoom to the marker 
      },
   }));



});