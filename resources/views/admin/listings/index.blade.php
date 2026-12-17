@extends('admin.layouts.app')

@section('title', 'Listings')

@push('styles')
<style>
    .adm-topbar { display: none !important; }
</style>
@endpush

@section('content')
<div id="listingsListView">
    <div class="cms-page-header" style="margin-bottom: 22px;">
        <h1 style="font-size: 20px; font-weight: 700; color: #1e293b; margin: 0 0 4px 0; font-family: var(--font-display, 'Outfit', sans-serif); letter-spacing: -0.01em;">Listings</h1>
        <div style="font-size: 13px; color: #8c9ba5; font-weight: 400;">Home &ndash; Manage &ndash; Listing</div>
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
                <input type="text" id="listingSearchInput" placeholder="Search..." oninput="filterListingsTable(this.value)" style="width:100%; background:#f8fafc; border:1px solid #f1f5f9; border-radius:10px; padding:10px 14px 10px 40px; font-size:13.5px; color:#1e293b; outline:none; transition:all 0.2s;" onfocus="this.style.borderColor='#cbd5e1'; this.style.background='#ffffff';" onblur="this.style.borderColor='#f1f5f9'; this.style.background='#f8fafc';">
            </div>

            <div style="display:flex; gap:10px; align-items:center;">
                <a href="{{ route('admin.listings.create') }}" class="adm-btn adm-btn-primary" style="display:inline-flex; align-items:center; gap:6px; font-size:13px; padding:8px 16px; border-radius:8px; text-decoration:none;">
                    @include('admin.partials.icon', ['name' => 'plus']) Add Listing
                </a>
            </div>
        </div>

        <div style="width:100%; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:80px;">#</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em;">NAME</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:140px;">STATUS</th>
                        <th style="padding:10px 12px; font-size:12px; font-weight:700; color:#8c9ba5; letter-spacing:0.06em; width:150px; text-align:right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="listingsTableBody">
                    @forelse($listings as $index => $listing)
                        <tr class="listing-row" data-search="{{ strtolower($listing->title . ' ' . $listing->slug) }}" style="border-bottom:1px solid #f8fafc; transition:background 0.15s;" onmouseover="this.style.background='#fafbfd'" onmouseout="this.style.background='transparent'">
                            <td style="padding:14px 12px; font-size:13.5px; color:#64748b; font-weight:500;">{{ $index + 1 }}</td>
                            <td style="padding:14px 12px;">
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <a href="{{ route('admin.listings.edit', $listing) }}" style="font-size:14px; font-weight:600; color:#1e293b; text-decoration:none;">
                                        {{ $listing->title }}
                                    </a>
                                    <span style="font-size:10.5px; font-weight:700; padding:2px 7px; border-radius:5px; background:#faf6f0; color:#BFA16A; border:1px solid rgba(191,161,106,0.3); text-transform:uppercase;">LISTING</span>
                                </div>
                                <div style="font-size:12px; color:#94a3b8; margin-top:2px; font-family:Consolas, Monaco, monospace;">/{{ ltrim(\App\Models\Page::listingsMainSlug(), '/') }}/{{ ltrim($listing->slug, '/') }}</div>
                            </td>
                            <td style="padding:14px 12px;">
                                @if(($listing->status ?? 'publish') !== 'draft')
                                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#15803d; background:#f0fdf4; border:1px solid #bbf7d0; padding:4px 10px; border-radius:6px;">
                                        <span style="width:6px; height:6px; border-radius:50%; background:#22c55e;"></span> Publish
                                    </span>
                                @else
                                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#b45309; background:#fffbeb; border:1px solid #fde68a; padding:4px 10px; border-radius:6px;">
                                        <span style="width:6px; height:6px; border-radius:50%; background:#f59e0b;"></span> Draft
                                    </span>
                                @endif
                            </td>
                            <td style="padding:14px 12px; text-align:right; white-space:nowrap;">
                                <div style="display:inline-flex; align-items:center; gap:6px;">
                                    <a href="{{ route('admin.listings.edit', $listing) }}" title="Edit Listing" style="width:32px; height:32px; border-radius:8px; border:1px solid #e2e8f0; background:#ffffff; color:#475569; display:inline-flex; align-items:center; justify-content:center; text-decoration:none;">
                                        @include('admin.partials.icon', ['name' => 'edit', 'size' => 15])
                                    </a>
                                    <a href="{{ $listing->url }}" target="_blank" title="View Live Page" style="width:32px; height:32px; border-radius:8px; border:1px solid #e2e8f0; background:#ffffff; color:#475569; display:inline-flex; align-items:center; justify-content:center; text-decoration:none;">
                                        @include('admin.partials.icon', ['name' => 'eye', 'size' => 15])
                                    </a>
                                    <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}" onsubmit="return confirm('Delete this listing?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete Listing" style="width:32px; height:32px; border-radius:8px; border:1px solid #fee2e2; background:#fff5f5; color:#dc2626; display:inline-flex; align-items:center; justify-content:center; cursor:pointer;">
                                            @include('admin.partials.icon', ['name' => 'trash', 'size' => 15])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:36px 12px; text-align:center; color:#94a3b8; font-size:14px;">
                                No listings found. Click <strong>Add Listing</strong> to create your first property listing.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterListingsTable(query) {
    var q = (query || '').toLowerCase().trim();
    document.querySelectorAll('#listingsTableBody .listing-row').forEach(function(row) {
        var text = row.getAttribute('data-search') || '';
        row.style.display = text.indexOf(q) !== -1 ? '' : 'none';
    });
}
</script>
@endsection

