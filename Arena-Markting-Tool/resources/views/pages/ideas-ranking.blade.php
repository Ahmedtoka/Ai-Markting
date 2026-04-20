@extends('layouts.app')
@section('title', 'Ideas Ranking')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 11 of 16</span>
      <span class="page-eyebrow-phase">Strategy Phase</span>
    </div>
    <h1 class="page-title">Ideas Ranking</h1>
    <p class="page-subtitle">Arena ranks your selected ideas based on four dimensions: Impact, Effort, Product Value, and Market Fit. Every ranking is explained — not arbitrary. Re-order or override as needed.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">Export Ranking</button>
    <a href="{{ route('execution-decision') }}" class="btn btn-primary">Decide Production Type →</a>
  </div>
</div>

<div class="notice notice-info">
  <span class="notice-icon">💡</span>
  <div>Rankings are a starting point, not a final decision. Your team's production capacity and current priorities should be layered on top. Override any ranking by changing the priority label directly.</div>
</div>

{{-- Ranked Ideas --}}
<div class="flex flex-col gap-5">

  {{-- Rank 1 --}}
  <div class="card" style="border-color:rgba(93,232,176,.2); position:relative; overflow:hidden;">
    <div style="position:absolute; top:0; left:0; width:4px; height:100%; background:var(--green);"></div>
    <div style="padding-left:var(--sp-2);">
      <div class="card-header">
        <div style="display:flex; align-items:center; gap:var(--sp-4);">
          <div style="width:44px; height:44px; border-radius:50%; background:var(--green-bg); border:2px solid var(--green); display:grid; place-items:center; font-size:18px; font-weight:900; color:var(--green); flex-shrink:0;">1</div>
          <div>
            <div style="font-size:16px; font-weight:800;">🎬 Reel — "3 ways to style the Ivory Linen Dress"</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag tag-green">Priority: Highest</span>
              <span class="tag">Reel</span>
              <span class="tag">Ivory Linen Dress (primary)</span>
              <span class="tag">+ Soft White Shirt (support)</span>
            </div>
          </div>
        </div>
        <div style="display:flex; gap:var(--sp-2); flex-shrink:0; flex-wrap:wrap;">
          <button class="btn btn-sm btn-ghost">Override ↕</button>
          <span class="pill pill-done pill-no-dot">Top Priority</span>
        </div>
      </div>

      <div class="grid grid-4" style="gap:var(--sp-4); margin-bottom:var(--sp-4);">
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Impact</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">High</div>
          <div class="metric-meta">Closes biggest gap</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Effort</div>
          <div style="font-size:18px; font-weight:900; color:var(--amber);">Medium</div>
          <div class="metric-meta">Needs shoot / edit</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Product Value</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">High</div>
          <div class="metric-meta">Hero SKU · 1,299 EGP</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Market Fit</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">High</div>
          <div class="metric-meta">Proven competitor pattern</div>
        </div>
      </div>

      <div class="ranking-reason">
        <div class="ranking-reason-label">Why it's ranked #1</div>
        This idea is ranked highest because it directly addresses the most critical gap (reels, 45pp behind market average), uses the hero product with the strongest styling versatility, and is backed by the highest-performing content pattern in the competitor set. Impact is high, production effort is manageable with a half-day shoot, and the format has proven conversion behavior in this exact category.
      </div>
    </div>
  </div>

  {{-- Rank 2 --}}
  <div class="card" style="border-color:rgba(255,201,92,.2); position:relative; overflow:hidden;">
    <div style="position:absolute; top:0; left:0; width:4px; height:100%; background:var(--amber);"></div>
    <div style="padding-left:var(--sp-2);">
      <div class="card-header">
        <div style="display:flex; align-items:center; gap:var(--sp-4);">
          <div style="width:44px; height:44px; border-radius:50%; background:var(--amber-bg); border:2px solid var(--amber); display:grid; place-items:center; font-size:18px; font-weight:900; color:var(--amber); flex-shrink:0;">2</div>
          <div>
            <div style="font-size:16px; font-weight:800;">📸 Static — Limited Summer Drop: Mocha Occasion Dress</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag tag-amber">Priority: High</span>
              <span class="tag">Static Post</span>
              <span class="tag">Mocha Occasion Dress (primary)</span>
            </div>
          </div>
        </div>
        <div style="display:flex; gap:var(--sp-2); flex-shrink:0; flex-wrap:wrap;">
          <button class="btn btn-sm btn-ghost">Override ↕</button>
          <span class="pill pill-running pill-no-dot">Balanced</span>
        </div>
      </div>

      <div class="grid grid-4" style="gap:var(--sp-4); margin-bottom:var(--sp-4);">
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Impact</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">High</div>
          <div class="metric-meta">Direct conversion</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Effort</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">Low</div>
          <div class="metric-meta">Existing assets usable</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Product Value</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">High</div>
          <div class="metric-meta">Highest price · 1,699 EGP</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Market Fit</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">High</div>
          <div class="metric-meta">Veloura pattern proven</div>
        </div>
      </div>

      <div class="ranking-reason">
        <div class="ranking-reason-label">Why it's ranked #2</div>
        This idea combines the highest impact (offer clarity gap + highest price SKU) with the lowest production effort in the set — existing product photography is sufficient. The format is proven by both Veloura and Luna Edit. It should be the fastest idea to publish and is likely to generate immediate DM and sales activity. Ranked #2 only because the reel format has higher discovery potential.
      </div>
    </div>
  </div>

  {{-- Rank 3 --}}
  <div class="card" style="position:relative; overflow:hidden;">
    <div style="position:absolute; top:0; left:0; width:4px; height:100%; background:var(--blue-bright);"></div>
    <div style="padding-left:var(--sp-2);">
      <div class="card-header">
        <div style="display:flex; align-items:center; gap:var(--sp-4);">
          <div style="width:44px; height:44px; border-radius:50%; background:var(--bg-active); border:2px solid var(--blue-bright); display:grid; place-items:center; font-size:18px; font-weight:900; color:var(--cyan); flex-shrink:0;">3</div>
          <div>
            <div style="font-size:16px; font-weight:800;">📖 Story Set — Poll to Price Reveal Funnel</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Priority: Standard</span>
              <span class="tag">Stories</span>
              <span class="tag">Sand Beige Wrap Set (primary)</span>
              <span class="tag">+ Ivory Dress (support)</span>
            </div>
          </div>
        </div>
        <div style="display:flex; gap:var(--sp-2); flex-shrink:0; flex-wrap:wrap;">
          <button class="btn btn-sm btn-ghost">Override ↕</button>
          <span class="pill pill-info pill-no-dot">Engagement Builder</span>
        </div>
      </div>

      <div class="grid grid-4" style="gap:var(--sp-4); margin-bottom:var(--sp-4);">
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Impact</div>
          <div style="font-size:18px; font-weight:900; color:var(--amber);">Medium</div>
          <div class="metric-meta">Engagement-first</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Effort</div>
          <div style="font-size:18px; font-weight:900; color:var(--green);">Low</div>
          <div class="metric-meta">Design + copy only</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Product Value</div>
          <div style="font-size:18px; font-weight:900; color:var(--amber);">Medium</div>
          <div class="metric-meta">High priority · 1,499 EGP</div>
        </div>
        <div class="metric-card" style="padding:var(--sp-3);">
          <div class="metric-label">Market Fit</div>
          <div style="font-size:18px; font-weight:900; color:var(--amber);">Medium</div>
          <div class="metric-meta">1 competitor reference</div>
        </div>
      </div>

      <div class="ranking-reason">
        <div class="ranking-reason-label">Why it's ranked #3</div>
        This idea is a solid engagement builder with low production friction — stories require no new photography, only design assets and copy. The story funnel format is evidenced by Veloura but is less dominant than the reel and static patterns in this category. Ranked #3 because impact is medium (engagement, not direct sales) but should be run alongside #1 and #2 as part of the weekly posting rhythm.
      </div>
    </div>
  </div>

</div>

<div class="flex justify-end" style="margin-top:var(--sp-2);">
  <a href="{{ route('execution-decision') }}" class="btn btn-primary btn-lg">Decide How to Produce These →</a>
</div>

@endsection
