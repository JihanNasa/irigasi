<link rel="stylesheet" href="<?= VENDOR_URL ?>/leaflet/leaflet.css">
<link rel="stylesheet" href="<?= VENDOR_URL ?>/leaflet.draw/leaflet.draw.css">
<link rel="stylesheet" href="<?= VENDOR_URL ?>/leaflet.awesome-markers/leaflet.awesome-markers.css">
<link rel="stylesheet" href="<?= VENDOR_URL ?>/leaflet-search/dist/leaflet-search.min.css">
<link rel="stylesheet" href="<?= VENDOR_URL ?>/leaflet.groupedlayercontrol/leaflet.groupedlayercontrol.css">
<!-- <link rel="stylesheet" href="~/css/map.css"> -->

<style>
  /* disable most of leaflet draw toolbar */
  #world-map .leaflet-draw-draw-polyline,
  #world-map .leaflet-draw-draw-polygon,
  #world-map .leaflet-draw-draw-rectangle,
  #world-map .leaflet-draw-draw-circle,
  #world-map .leaflet-draw-draw-circlemarker {
    display: none;
  }
</style>

<!-- Begin Page Content -->
<div class="container-fluid h-100">

<!-- Map card -->
<div class="card h-100">
  <!-- <div class="card-header border-0">
    <h3 class="card-title">
      <i class="fas fa-map-marker-alt mr-1"></i>
    </h3>
  </div> -->
  <div id="world-map" class="card-body h-100">
    <!-- <div  class="h-100"></div> -->
  </div>
</div>
<!-- /.card -->

</div>

<script>
  lh.doc_onLoaded(() => {
    var e = lh.queryElement(".content-wrapper");
    lh.addClass(e, "position-relative");
    e = lh.queryElement(".content");
    lh.addClass(e, "position-absolute");
    lh.addClass(e, "pb-3");
    e.style.top = e.offsetTop + "px";
    e.style.bottom = 0;
    e.style.left = 0;
    e.style.right = 0;
  });
</script>

<script src="<?= VENDOR_URL ?>/leaflet/leaflet.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/Leaflet.draw.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/Leaflet.Draw.Event.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/Toolbar.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/Tooltip.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/ext/GeometryUtil.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/ext/LatLngUtil.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/ext/LineUtil.Intersect.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/ext/Polygon.Intersect.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/ext/Polyline.Intersect.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/ext/TouchEvents.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/Control.Draw.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/DrawToolbar.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.Feature.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.SimpleShape.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.Polyline.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.Marker.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.Circle.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.CircleMarker.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.Polygon.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/draw/handler/Draw.Rectangle.js"></script>
<!--
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/EditToolbar.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/EditToolbar.Edit.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/EditToolbar.Delete.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/Edit.Poly.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/Edit.Marker.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/Edit.SimpleShape.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/Edit.Rectangle.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/Edit.CircleMarker.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.draw/edit/handler/Edit.Circle.js"></script>
-->
<script src="<?= VENDOR_URL ?>/leaflet.GeoJSON.Ajax/GeoJSON.Style.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.GeoJSON.Ajax/GeoJSON.Ajax.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.GeoJSON.Ajax/layers/GeoJSON.Ajax.OSM.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.GeoJSON.Ajax/layers/GeoJSON.Ajax.WRI.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.GeoJSON.Ajax/Control.Layers.argsGeoJSON.js"></script>
<!--
<script src="<?= VENDOR_URL ?>/leaflet.shapefile/catiline.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.shapefile/leaflet.shpfile.js"></script>
-->
<script src="<?= VENDOR_URL ?>/leaflet.shapefile/shp.min.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.awesome-markers/leaflet.awesome-markers.min.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.wms/leaflet.wms.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet-search/dist/leaflet-search.min.js"></script>
<script src="<?= VENDOR_URL ?>/leaflet.groupedlayercontrol/leaflet.groupedlayercontrol.js"></script>

<script src="<?= ROOT_SITE ?>/res/js/app-peta.js"></script>