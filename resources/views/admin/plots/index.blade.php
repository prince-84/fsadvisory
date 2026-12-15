@extends('admin.layouts.app')

@section('title', 'Plots')

@push('styles')
<style>
    .adm-topbar { display: none !important; }
</style>
@endpush

@section('content')
<div id="plotsListView">
    <div class="cms-page-header" style="margin-bottom: 22px;">
        <h1 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0 0 4px 0; font-family: var(--font-display, 'Outfit', sans-serif); letter-spacing: -0.01em;">Plots</h1>
        <div style="font-size: 13px; color: #8c9ba5; font-weight: 400;">Home &ndash; Manage &ndash; Plot</div>
    </div>

    @if(session('success'))
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px;">
            @include('admin.partials.icon', ['name' => 'check'])
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="adm-card" style="background:#ffffff; border-radius:16px; border:1px solid #f1f5f9; box-shadow:0 1px 3px rgba(0,0,0,0.03); padding:28px 32px 36px; margin-bottom:30px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:26px; gap:16px; flex-wrap:wrap;">
            <div style="position:relative; width:100%; max-width:280px;">
                <svg style="position:absolute; left:14px; top:50%; transform:translateY(-50%); width:16px; height:16px; color:#94a3b8; pointer-events:none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="plotSearchInput" placeholder="Search..." oninput="filterPlotsTable(this.value)" style="width:100%; background:#f8fafc; border:1px solid #f1f5f9; border-radius:10px; padding:10px 14px 10px 40px; font-size:13.5px; color:#1e293b; outline:none; transition:all 0.2s;" onfocus="this.style.borderColor='#cbd5e1'; this.style.background='#ffffff';" onblur="this.style.borderColor='#f1f5f9'; this.style.background='#f8fafc';">
            </div>

            <div style="display:flex; gap:10px; align-items:center;">
                <a href="{{ route('admin.plots.create') }}" class="adm-btn adm-btn-primary" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; padding:8px 16px; border-radius:8px; text-decoration:none;">
                    @include('admin.partials.icon', ['name' => 'plus']) Add Plot
                </a>
            </div>
        </div>

        <div style="width:100%; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:80px;">#</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em;">NAME</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:170px;">CATEGORY</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:180px;">AREA</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:140px;">STATUS</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:150px; text-align:right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="plotsTableBody">
                    @forelse($plots as $index => $plot)
                        @php
                            $plotAreaName = $plot->community?->name ?: ($plot->location ?: '');
                            $plotCatName = $plot->category ?: '';
                        @endphp
                        <tr class="plot-row" data-search="{{ strtolower($plot->title . ' ' . $plot->slug . ' ' . $plotCatName . ' ' . $plotAreaName) }}" style="border-bottom:1px solid #f8fafc; transition:background 0.15s;" onmouseover="this.style.background='#fafbfd'" onmouseout="this.style.background='transparent'">
                            <td style="padding:14px 12px; font-size:13.5px; color:#64748b; font-weight:500;">{{ $index + 1 }}</td>
                            <td style="padding:14px 12px;">
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <a href="{{ route('admin.plots.edit', $plot) }}" style="font-size:14px; font-weight:600; color:#1e293b; text-decoration:none;">
                                        {{ $plot->title }}
                                    </a>
                                    <span style="font-size:10.5px; font-weight:700; padding:2px 7px; border-radius:5px; background:#faf6f0; color:#BFA16A; border:1px solid rgba(191,161,106,0.3); text-transform:uppercase;">PLOT</span>
                                </div>
                                <div style="font-size:12px; color:#94a3b8; margin-top:2px; font-family:Consolas, Monaco, monospace;">/plot/{{ ltrim($plot->slug, '/') }}</div>
                            </td>
                            <td style="padding:14px 12px; font-size:13px; color:#475569; font-weight:500;">
                                @if($plotCatName !== '')
                                    <span style="display:inline-block; font-size:12px; font-weight:600; color:#475569; background:#f8fafc; border:1px solid #e2e8f0; padding:4px 10px; border-radius:6px;">{{ $plotCatName }}</span>
                                @else
                                    <span style="color:#cbd5e1;">&mdash;</span>
                                @endif
                            </td>
                            <td style="padding:14px 12px; font-size:13px; color:#475569; font-weight:500;">
                                {{ $plotAreaName !== '' ? $plotAreaName : '—' }}
                            </td>
                            <td style="padding:14px 12px;">
                                @if(($plot->status ?? 'publish') !== 'draft')
                                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#15803d; background:#f0fdf4; border:1px solid #bbf7d0; padding:4px 10px; border-radius:6px;">
                                        <span style="width:6px; height:6px; border-radius:50%; background:#22c55e;"></span> Publish
                                    </span>
                                @else
                                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#b45309; background:#fffbeb; border:1px solid #fde68a; padding:4px 10px; border-radius:6px;">
                                        <span style="width:6px; height:6px; border-radius:50%; background:#f59e0b;"></span> Draft
                                    </span>
                                @endif
                            </td>
                            <td style="padding:14px 12px; text-align:right;">
                                <div style="display:inline-flex; align-items:center; gap:6px;">
                                    <a href="{{ route('admin.plots.edit', $plot) }}" class="cms-action-btn" title="Edit Plot" style="color:#64748b; padding:6px; border-radius:6px; display:inline-flex;">
                                        @include('admin.partials.icon', ['name' => 'edit'])
                                    </a>
                                    <a href="{{ url('/plot/' . ltrim($plot->slug, '/')) }}" target="_blank" rel="noopener" class="cms-action-btn" title="View Live Plot" style="color:#64748b; padding:6px; border-radius:6px; display:inline-flex;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.plots.destroy', $plot) }}" style="display:inline;" onsubmit="return confirm('Delete this plot?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cms-action-btn cms-action-delete" title="Delete Plot" style="border:none; background:none; cursor:pointer; color:#64748b; padding:6px; border-radius:6px; display:inline-flex;">
                                            @include('admin.partials.icon', ['name' => 'trash'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:40px 14px; text-align:center; color:#94a3b8; font-size:13.5px;">
                                No plots created yet. Click "+ Add Plot" above to create your first plot detail page.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterPlotsTable(q) {
    const term = (q || '').toLowerCase().trim();
    document.querySelectorAll('#plotsTableBody .plot-row').forEach(row => {
        const hay = row.getAttribute('data-search') || '';
        row.style.display = (!term || hay.includes(term)) ? '' : 'none';
    });
}
</script>
@endsection

