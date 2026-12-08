{{-- Memuat Leaflet (peta OpenStreetMap) satu kali per halaman. --}}
@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <style>
            .rs-pin {
                display: flex; align-items: center; justify-content: center;
                border-radius: 9999px; color: #fff; font-weight: 800; font-size: 13px;
                border: 3px solid #fff; box-shadow: 0 2px 6px rgba(15, 23, 42, .35);
            }
            .rs-pin-active { box-shadow: 0 0 0 4px rgba(37, 99, 235, .35), 0 2px 8px rgba(15, 23, 42, .4); }
        </style>
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            // Lapisan peta bersama untuk semua peta RuteSales.
            // Utama: OpenStreetMap. Bila server OSM menolak (mis. "Access blocked" 403 saat dibuka dari domain
            // tertentu seperti *.app.github.dev), otomatis beralih ke basemap CARTO yang juga memakai data OSM.
            window.rsTileLayer = function (map) {
                const osmAttr = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>';
                const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: osmAttr,
                    referrerPolicy: 'strict-origin-when-cross-origin'
                });
                const carto = () => L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                    maxZoom: 20,
                    subdomains: 'abcd',
                    attribution: osmAttr + ' &copy; <a href="https://carto.com/attributions">CARTO</a>'
                });

                if (window.rsTileFallback) {
                    return carto().addTo(map);
                }
                osm.addTo(map);

                // Tile yang diblokir tetap berupa gambar (403), sehingga tidak memicu tileerror. Uji satu tile lewat fetch.
                const probe = window.rsTileProbe || (window.rsTileProbe = fetch('https://tile.openstreetmap.org/0/0/0.png', {
                    referrerPolicy: 'strict-origin-when-cross-origin', cache: 'no-store'
                }).then((r) => r.ok).catch(() => false));
                probe.then((ok) => {
                    if (ok) return;
                    window.rsTileFallback = true;
                    map.removeLayer(osm);
                    carto().addTo(map);
                });
                return osm;
            };
        </script>
    @endpush
@endonce
