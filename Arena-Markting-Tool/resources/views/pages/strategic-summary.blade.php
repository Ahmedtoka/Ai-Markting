@extends('layouts.app')
@section('title', 'Strategic Summary')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 8 of 16</span>
      <span class="page-eyebrow-phase">Strategy Phase</span>
    </div>
    <h1 class="page-title">Strategic Summary</h1>
    <p class="page-subtitle">The research phase is complete. This is Arena's synthesized read on where Noir Atelier stands, what the market is doing, and what the clearest path forward looks like.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">Export Summary PDF</button>
    <a href="{{ route('product-base') }}" class="btn btn-primary">Set Up Product Base →</a>
  </div>
</div>

{{-- Summary Cards --}}
<div class="grid grid-2">
  <div class="card card-accent">
    <div class="card-header">
      <div class="card-title">📍 Brand Position</div>
    </div>
    <div style="font-size:13.5px; color:var(--text-secondary); line-height:1.8;">
      Noir Atelier is a premium Egyptian women fashion brand with genuinely strong visual identity, consistent aesthetic, and a well-positioned product range in the 899–1,699 EGP segment. <strong style="color:var(--text-primary);">The brand has good ingredients but is significantly under-leveraged on social execution.</strong> Competitors are using the same platforms more aggressively and more strategically.
    </div>
  </div>

  <div class="card" style="border-color:rgba(255,112,135,.18);">
    <div class="card-header">
      <div class="card-title" style="color:var(--red);">⚠️ Main Competitive Threat</div>
    </div>
    <div style="font-size:13.5px; color:var(--text-secondary); line-height:1.8;">
      The gap is primarily behavioral, not product-based. Competitors communicate styling context, price, and urgency more clearly and more frequently. <strong style="color:var(--text-primary);">Luna Edit alone posts 2.5× more often and publishes 4× more reels per week.</strong> The audience is being served better content by competing brands — at the same price point, with similar products.
    </div>
  </div>

  <div class="card" style="border-color:rgba(93,232,176,.18);">
    <div class="card-header">
      <div class="card-title" style="color:var(--green);">🚀 Best Opportunity (30 Days)</div>
    </div>
    <div style="font-size:13.5px; color:var(--text-secondary); line-height:1.8;">
      The fastest path to competitive parity doesn't require new products or new photoshoots. <strong style="color:var(--text-primary);">Publishing styling reels with existing products, adding price to captions, and beginning weekly hero product pushes</strong> would close the most visible gaps within the first 30 days. Social proof content (UGC) is a white space with first-mover advantage available now.
    </div>
  </div>

  <div class="card" style="border-color:rgba(76,119,219,.25);">
    <div class="card-header">
      <div class="card-title" style="color:var(--cyan);">🎯 Strategic Direction</div>
    </div>
    <div style="font-size:13.5px; color:var(--text-secondary); line-height:1.8;">
      Arena recommends a <strong style="color:var(--text-primary);">"Show, Sell, Educate"</strong> content model for the next 30 days — prioritizing styling reels (Show), hero product offer posts (Sell), and occasion/styling guides (Educate). This mirrors what competitors are doing but adds the narrative depth they are missing.
    </div>
  </div>
</div>

{{-- Research Summary Stats --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Research Completed</div>
    <div class="card-subtitle">What Arena analyzed over the past research session. All data is based on the last 30 days.</div>
  </div>
  <div class="metrics-row">
    <div class="metric-card">
      <div class="metric-label">Posts Analyzed</div>
      <div class="metric-value blue">84</div>
      <div class="metric-meta">Across brand + 3 competitors</div>
    </div>
    <div class="metric-card">
      <div class="metric-label">Competitors Deep-Dived</div>
      <div class="metric-value green">3</div>
      <div class="metric-meta">Luna Edit · Bloom · Veloura</div>
    </div>
    <div class="metric-card">
      <div class="metric-label">Gap Dimensions</div>
      <div class="metric-value">6</div>
      <div class="metric-meta">Measured & evidence-backed</div>
    </div>
    <div class="metric-card">
      <div class="metric-label">Cross-Brand Patterns</div>
      <div class="metric-value amber">3</div>
      <div class="metric-meta">Identified in market set</div>
    </div>
  </div>
</div>

{{-- Gap Priority Summary --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Gap Priority Order — What to Focus On First</div>
    <div class="card-subtitle">This order is based on impact, effort, and market evidence. Use it to guide idea selection and production planning.</div>
  </div>
  <div class="flex flex-col gap-3">
    <div class="panel" style="display:flex; align-items:center; gap:var(--sp-5); border-color:rgba(255,112,135,.2);">
      <div style="width:36px; height:36px; border-radius:50%; background:var(--red-bg); border:2px solid var(--red); display:grid; place-items:center; font-size:14px; font-weight:900; color:var(--red); flex-shrink:0;">1</div>
      <div style="flex:1;">
        <div style="font-size:14px; font-weight:700; margin-bottom:3px;">Start publishing styling reels — minimum 2 per week</div>
        <div style="font-size:12px; color:var(--text-secondary);">Immediately closes the biggest format gap. Uses existing product assets. Can start this week.</div>
      </div>
      <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; flex-shrink:0;">
        <span class="tag tag-red">Impact: High</span><span class="tag tag-green">Effort: Low-Medium</span>
      </div>
    </div>

    <div class="panel" style="display:flex; align-items:center; gap:var(--sp-5); border-color:rgba(255,201,92,.2);">
      <div style="width:36px; height:36px; border-radius:50%; background:var(--amber-bg); border:2px solid var(--amber); display:grid; place-items:center; font-size:14px; font-weight:900; color:var(--amber); flex-shrink:0;">2</div>
      <div style="flex:1;">
        <div style="font-size:14px; font-weight:700; margin-bottom:3px;">Add price to all captions immediately</div>
        <div style="font-size:12px; color:var(--text-secondary);">Zero effort change. Immediate conversion impact. No new content needed.</div>
      </div>
      <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; flex-shrink:0;">
        <span class="tag tag-amber">Impact: High</span><span class="tag tag-green">Effort: Zero</span>
      </div>
    </div>

    <div class="panel" style="display:flex; align-items:center; gap:var(--sp-5); border-color:rgba(255,201,92,.15);">
      <div style="width:36px; height:36px; border-radius:50%; background:var(--amber-bg); border:2px solid var(--amber); display:grid; place-items:center; font-size:14px; font-weight:900; color:var(--amber); flex-shrink:0;">3</div>
      <div style="flex:1;">
        <div style="font-size:14px; font-weight:700; margin-bottom:3px;">Run weekly hero product offer posts with urgency framing</div>
        <div style="font-size:12px; color:var(--text-secondary);">Pick 1–2 hero SKUs each week and publish a direct sales post with price, stock signal, and CTA.</div>
      </div>
      <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; flex-shrink:0;">
        <span class="tag tag-amber">Impact: High</span><span class="tag tag-amber">Effort: Low</span>
      </div>
    </div>

    <div class="panel" style="display:flex; align-items:center; gap:var(--sp-5);">
      <div style="width:36px; height:36px; border-radius:50%; background:var(--bg-active); border:2px solid var(--border-soft); display:grid; place-items:center; font-size:14px; font-weight:900; color:var(--text-secondary); flex-shrink:0;">4</div>
      <div style="flex:1;">
        <div style="font-size:14px; font-weight:700; margin-bottom:3px;">Begin story funnel sequences</div>
        <div style="font-size:12px; color:var(--text-secondary);">Simple 3–4 story arc: teaser → poll → reveal → CTA. One per week is enough to establish the pattern.</div>
      </div>
      <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; flex-shrink:0;">
        <span class="tag">Impact: Medium</span><span class="tag tag-green">Effort: Low</span>
      </div>
    </div>

    <div class="panel" style="display:flex; align-items:center; gap:var(--sp-5); border-color:rgba(93,232,176,.15);">
      <div style="width:36px; height:36px; border-radius:50%; background:var(--green-bg); border:2px solid var(--green); display:grid; place-items:center; font-size:14px; font-weight:900; color:var(--green); flex-shrink:0;">5</div>
      <div style="flex:1;">
        <div style="font-size:14px; font-weight:700; margin-bottom:3px;">Launch UGC / social proof content</div>
        <div style="font-size:12px; color:var(--text-secondary);">First-mover advantage available. Request 3–5 customer photos and start reposting with permission. Even one per week establishes the category whitespace.</div>
      </div>
      <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; flex-shrink:0;">
        <span class="tag tag-green">Impact: High (long-term)</span><span class="tag tag-green">Effort: Low</span>
      </div>
    </div>
  </div>
</div>

<div class="flex justify-end">
  <a href="{{ route('product-base') }}" class="btn btn-primary btn-lg">Set Up Product Base →</a>
</div>

@endsection
