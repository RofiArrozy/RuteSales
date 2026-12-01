@props(['stores', 'height' => '560px'])

@php
    $mapId = 'stores-map-' . uniqid();

    $points = collect($stores)->map(fn ($s) => [
        'name' => $s->name,
        'owner' => $s->owner_name,
        'address' => $s->address,
        'area' => $s->area,
        'active' => $s->status === 'active',
        'visits' => (int) ($s->route_visits_count ?? 0),
        'lat' => is_null($s->latitude) ? null : (float) $s->latitude,
        'lng' => is_null($s->longitude) ? null : (float) $s->longitude,
        'show' => route('stores.show', $s->id),
        'edit' => route('stores.edit', $s->id),
    ]);

    $located = $points->filter(fn ($p) => !is_null($p['lat']) && !is_null($p['lng']))->values();
    $missing = collect($stores)->filter(fn ($s) => is_null($s->latitude) || is_null($s->longitude))->values();
    $activeCount = $located->where('active', true)->count();
@endphp

<x-leaflet-assets />

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden" id="stores-map-card">
    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-bold text-slate-900 text-base">Peta Sebaran Toko</h2>
            <p class="text-xs text-slate-400">
                {{ $located->count() }} toko tampil di peta ({{ $activeCount }} aktif, {{ $located->count() - $activeCount }} nonaktif). Klik pin untuk detail.
            </p>
        </div>
        <div class="flex items-center gap-4 text-xs text-slate-600">
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full" style="background:#2563eb"></span> Aktif</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full" style="background:#94a3b8"></span> Nonaktif</span>
        </div>
    </div>

    @if($missing->isNotEmpty())
        <div class="px-5 py-3 bg-amber-50 border-b border-amber-100 text-xs text-amber-800" id="stores-map-missing">
            <strong>{{ $missing->count() }} toko belum punya koordinat</strong> sehingga tidak tampil di peta:
            @foreach($missing as $m)<a href="{{ route('stores.edit', $m->id) }}" class="underline font-semibold hover:text-amber-900">{{ $m->name }}</a>{{ $loop->last ? '.' : ',' }} @endforeach
            Klik nama toko untuk melengkapi lokasinya.
        </div>
    @endif

    @if($located->isEmpty())
        <div class="p-10 text-center text-sm text-slate-400">Tidak ada toko dengan koordinat yang sesuai dengan filter.</div>
    @else
        <div id="{{ $mapId }}" style="height: {{ $height }}; width: 100%; z-index: 0;"></div>
    @endif
</div>

@if($located->isNotEmpty())
    @push('scripts')
        <script>
            // Tunggu halaman siap agar Leaflet (dimuat lewat stack yang sama) sudah tersedia.
            document.addEventListener('DOMContentLoaded', function () {
                const points = @json($located);
                const el = document.getElementById(@json($mapId));

                const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[c]));

                const map = L.map(el, { scrollWheelZoom: false });
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);

                const latlngs = [];
                points.forEach((p) => {
                    const color = p.active ? '#2563eb' : '#94a3b8';
                    const icon = L.divIcon({
                        className: '',
                        iconSize: [22, 22],
                        iconAnchor: [11, 11],
                        popupAnchor: [0, -11],
                        html: `<div class="rs-pin" style="width:22px;height:22px;background:${color}"></div>`
                    });
                    const popup = `
                        <div style="min-width:220px;font-size:12px;line-height:1.45">
                            <strong style="font-size:13px">${esc(p.name)}</strong>
                            <span style="margin-left:4px;padding:1px 6px;border-radius:9999px;font-size:10px;font-weight:700;background:${p.active ? '#dbeafe' : '#f1f5f9'};color:${p.active ? '#1d4ed8' : '#475569'}">${p.active ? 'Aktif' : 'Nonaktif'}</span><br>
                            Pemilik: ${esc(p.owner)}<br>
                            <span style="color:#64748b">${esc(p.address)}</span><br>
                            Area: ${esc(p.area || '-')} &middot; Dikunjungi ${esc(p.visits)} kali
                            <div style="margin-top:6px;display:flex;gap:6px">
                                <a href="${esc(p.show)}" style="padding:2px 8px;border-radius:6px;background:#eff6ff;color:#1d4ed8;font-weight:600;text-decoration:none">Detail</a>
                                <a href="${esc(p.edit)}" style="padding:2px 8px;border-radius:6px;background:#fffbeb;color:#b45309;font-weight:600;text-decoration:none">Edit</a>
                            </div>
                        </div>`;
                    L.marker([p.lat, p.lng], { icon, title: p.name, zIndexOffset: p.active ? 100 : 0 })
                        .addTo(map)
                        .bindPopup(popup);
                    latlngs.push([p.lat, p.lng]);
                });

                map.fitBounds(L.latLngBounds(latlngs).pad(0.15), { maxZoom: 16 });
                window.rsStoresMap = map;
            });
        </script>
    @endpush
@endif
