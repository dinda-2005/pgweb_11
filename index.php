<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

    <title>Web-GIS with Geoserver and Leaflet</title>

    <style>
        body {
            margin: 0;
            padding: 0;
        }

        #map {
            width: 100%;
            height: 100vh;
        }

        .legend {
            background: white;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            max-height: 320px;
            overflow-y: auto;
            line-height: 1.4;
        }
    </style>
</head>

<body>

    <div id="map"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

    <script>
        // ===============================
        // MAP DASAR
        // ===============================
        var map = L.map("map").setView([-7.732521, 110.402376], 11);

        var osm = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution: "© OpenStreetMap contributors",
        }).addTo(map);

        // ===============================
        // LAYER WMS DARI GEOSERVER
        // ===============================

        // 1. ADMINISTRASIDESA_AR_25K
        var desa = L.tileLayer.wms(
            "http://localhost:8080/geoserver/PGWEB_SLEMAN/wms",
            {
                layers: "PGWEB_SLEMAN:ADMINISTRASIDESA_AR_25K",
                format: "image/png",
                transparent: true
            }
        ).addTo(map);

        // 2. JALAN_LN_25K
        var jalan = L.tileLayer.wms(
            "http://localhost:8080/geoserver/Tiara/wms",
            {
                layers: "Tiara:JALAN_LN_25K",
                format: "image/png",
                transparent: true
            }
        ).addTo(map);

        // 3. DATA KECAMATAN
        var kecamatan = L.tileLayer.wms(
            "http://localhost:8080/geoserver/administrasi/wms",
            {
                layers: "administrasi:data_kecamatan",
                format: "image/png",
                transparent: true
            }
        ).addTo(map);

        //4. WMS Geoportal Sleman (opsional)
        // var wmsLayer2 = L.Geoserver.wms("https://geoportal.slemankab.go.id/geoserver/wms", {
        //     layers: "geonode:jalan_kabupaten_sleman_2023",
        //     transparent: true,
        // });
        // wmsLayer2.addTo(map);

        // ===============================
        // LAYER CONTROL
        // ===============================
        var overlayLayers = {
            "Administrasi Desa (AR_25K)": desa,
            "Jalan 25K": jalan,
            "Data Kecamatan": kecamatan
        };

        L.control.layers(null, overlayLayers).addTo(map);

        // ===============================
        // LEGENDA OTOMATIS DARI GEOSERVER
        // ===============================
        var legend = L.control({ position: "bottomright" });

        legend.onAdd = function (map) {
            var div = L.DomUtil.create("div", "legend");

            div.innerHTML += "<h4>Legenda</h4>";

            // ---- LEGEND DARI WMS ----

            // ADMINISTRASI DESA
            div.innerHTML += "<b>Administrasi Desa</b><br>";
            div.innerHTML +=
                '<img src="http://localhost:8080/geoserver/PGWEB_SLEMAN/wms?' +
                'REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=PGWEB_SLEMAN:ADMINISTRASIDESA_AR_25K"><br><br>';

            // JALAN
            div.innerHTML += "<b>Jalan 25K</b><br>";
            div.innerHTML +=
                '<img src="http://localhost:8080/geoserver/Tiara/wms?' +
                'REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=Tiara:JALAN_LN_25K"><br><br>';

            // KECAMATAN
            div.innerHTML += "<b>Data Kecamatan</b><br>";
            div.innerHTML +=
                '<img src="http://localhost:8080/geoserver/administrasi/wms?' +
                'REQUEST=GetLegendGraphic&VERSION=1.0.0&FORMAT=image/png&LAYER=administrasi:data_kecamatan"><br>';

            return div;
        };

        legend.addTo(map);
    </script>

</body>

</html>
