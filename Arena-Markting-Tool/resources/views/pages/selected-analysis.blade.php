@extends('layouts.app')
@section('title', 'Market Intelligence')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 6 of 16</span>
      <span class="page-eyebrow-phase">Research Phase</span>
    </div>
    <h1 class="page-title">Market Intelligence</h1>
    <p class="page-subtitle">Arena compares your brand against the selected market set on key dimensions — and surfaces cross-brand patterns emerging in the last 30 days.</p>
  </div>
  <div class="page-actions">
    <span class="pill pill-info pill-no-dot">3 Competitors Analyzed</span>
    <a href="{{ route('gaps') }}" class="btn btn-primary">Continue to Gap Map →</a>
  </div>
</div>

{{-- Comparison Snapshot --}}
<div class="card card-accent">
  <div class="card-header">
    <div class="card-title">Where You Are Losing — At a Glance</div>
    <div class="card-subtitle">Direct comparison across 6 dimensions. Based on last 30 days. Your brand vs. the average of 3 selected competitors.</div>
  </div>
  <div class="grid grid-2" style="gap:var(--sp-6);">
    <div class="flex flex-col gap-4">
      <div>
        <div class="bar-label-row">
          <strong>Reels Usage</strong>
          <span style="display:flex; gap:var(--sp-4);">
            <span style="color:var(--red);">You: 21%</span>
            <span style="color:var(--green);">Market avg: 66%</span>
          </span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:var(--sp-2);">
          <div><div style="font-size:10px; color:var(--red); margin-bottom:3px;">Noir Atelier</div><div class="bar-track"><div class="bar-fill red" style="width:21%"></div></div></div>
          <div><div style="font-size:10px; color:var(--green); margin-bottom:3px;">Market Avg</div><div class="bar-track"><div class="bar-fill" style="width:66%"></div></div></div>
        </div>
        <div class="notice notice-amber" style="margin-top:var(--sp-3); padding:var(--sp-2) var(--sp-3);">
          <span>⚠️</span> Gap: <strong>45 percentage points</strong> — Critical priority
        </div>
      </div>

      <div>
        <div class="bar-label-row">
          <strong>Offer Clarity (price in posts)</strong>
          <span style="display:flex; gap:var(--sp-4);">
            <span style="color:var(--red);">You: 0%</span>
            <span style="color:var(--green);">Market avg: 58%</span>
          </span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:var(--sp-2);">
          <div><div style="font-size:10px; color:var(--red); margin-bottom:3px;">Noir Atelier</div><div class="bar-track"><div class="bar-fill red" style="width:0%"></div></div></div>
          <div><div style="font-size:10px; color:var(--green); margin-bottom:3px;">Market Avg</div><div class="bar-track"><div class="bar-fill" style="width:58%"></div></div></div>
        </div>
        <div class="notice notice-amber" style="margin-top:var(--sp-3); padding:var(--sp-2) var(--sp-3);">
          <span>⚠️</span> Gap: <strong>58 percentage points</strong> — Critical priority
        </div>
      </div>

      <div>
        <div class="bar-label-row">
          <strong>Posting Frequency</strong>
          <span style="display:flex; gap:var(--sp-4);">
            <span style="color:var(--amber);">You: 2.5/wk</span>
            <span style="color:var(--green);">Market avg: 5.2/wk</span>
          </span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:var(--sp-2);">
          <div><div style="font-size:10px; color:var(--amber); margin-bottom:3px;">Noir Atelier</div><div class="bar-track"><div class="bar-fill amber" style="width:32%"></div></div></div>
          <div><div style="font-size:10px; color:var(--green); margin-bottom:3px;">Market Avg</div><div class="bar-track"><div class="bar-fill" style="width:72%"></div></div></div>
        </div>
      </div>
    </div>

    <div class="flex flex-col gap-4">
      <div>
        <div class="bar-label-row">
          <strong>Styling Education Content</strong>
          <span style="display:flex; gap:var(--sp-4);">
            <span style="color:var(--amber);">You: 15%</span>
            <span style="color:var(--green);">Market avg: 44%</span>
          </span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:var(--sp-2);">
          <div><div style="font-size:10px; color:var(--amber); margin-bottom:3px;">Noir Atelier</div><div class="bar-track"><div class="bar-fill amber" style="width:15%"></div></div></div>
          <div><div style="font-size:10px; color:var(--green); margin-bottom:3px;">Market Avg</div><div class="bar-track"><div class="bar-fill" style="width:44%"></div></div></div>
        </div>
      </div>

      <div>
        <div class="bar-label-row">
          <strong>Social Proof / UGC</strong>
          <span style="display:flex; gap:var(--sp-4);">
            <span style="color:var(--red);">You: 0%</span>
            <span style="color:var(--text-secondary);">Market avg: 8%</span>
          </span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:var(--sp-2);">
          <div><div style="font-size:10px; color:var(--red); margin-bottom:3px;">Noir Atelier</div><div class="bar-track"><div class="bar-fill red" style="width:0%"></div></div></div>
          <div><div style="font-size:10px; color:var(--text-secondary); margin-bottom:3px;">Market Avg (low)</div><div class="bar-track"><div class="bar-fill" style="width:8%"></div></div></div>
        </div>
        <div class="notice notice-green" style="margin-top:var(--sp-3); padding:var(--sp-2) var(--sp-3);">
          <span>✅</span> White space opportunity — no competitor owns this yet
        </div>
      </div>

      <div>
        <div class="bar-label-row">
          <strong>Hero Product Focus</strong>
          <span style="display:flex; gap:var(--sp-4);">
            <span style="color:var(--amber);">You: Medium</span>
            <span style="color:var(--green);">Market avg: High</span>
          </span>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:var(--sp-2);">
          <div><div style="font-size:10px; color:var(--amber); margin-bottom:3px;">Noir Atelier</div><div class="bar-track"><div class="bar-fill amber" style="width:40%"></div></div></div>
          <div><div style="font-size:10px; color:var(--green); margin-bottom:3px;">Market Avg</div><div class="bar-track"><div class="bar-fill" style="width:75%"></div></div></div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Per-Competitor Analysis Status --}}
<div class="grid grid-3">
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">👗 Luna Edit</div>
        <div class="card-subtitle">High match · Most direct competitor</div>
      </div>
      <span class="pill pill-done pill-no-dot">Complete</span>
    </div>
    <div class="step-list">
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Content collection</div><div class="step-desc">34 posts analyzed</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Format mix measured</div><div class="step-desc">Reels 72% dominant</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Theme detection</div><div class="step-desc">3 recurring patterns</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Brand baseline compare</div><div class="step-desc">6 dimension gap scored</div></div></div><span class="pill pill-done">Done</span></div>
    </div>
    <div class="notice notice-info" style="margin-top:var(--sp-4);">
      <span class="notice-icon">📍</span>
      Wins on reels consistency and price-forward hero content. Key benchmark for format and conversion strategy.
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">🌸 Atelier Bloom</div>
        <div class="card-subtitle">High match · Campaign storytelling leader</div>
      </div>
      <span class="pill pill-done pill-no-dot">Complete</span>
    </div>
    <div class="step-list">
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Content collection</div><div class="step-desc">28 posts analyzed</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Format mix measured</div><div class="step-desc">Carousels 44% · Reels 38%</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Theme detection</div><div class="step-desc">Campaign arc pattern found</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Brand baseline compare</div><div class="step-desc">Stronger narrative, weaker sales</div></div></div><span class="pill pill-done">Done</span></div>
    </div>
    <div class="notice notice-info" style="margin-top:var(--sp-4);">
      <span class="notice-icon">📍</span>
      Stronger story arcs and campaign sequencing. Best benchmark for content planning and thematic consistency.
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">✨ Veloura</div>
        <div class="card-subtitle">Medium match · Visual + sales benchmark</div>
      </div>
      <span class="pill pill-done pill-no-dot">Complete</span>
    </div>
    <div class="step-list">
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Content collection</div><div class="step-desc">22 posts analyzed</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Format mix measured</div><div class="step-desc">Static 56% · Reels 32%</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Theme detection</div><div class="step-desc">Price-clarity as differentiator</div></div></div><span class="pill pill-done">Done</span></div>
      <div class="step-item done"><div class="step-left"><div class="step-num">✓</div><div><div class="step-title">Brand baseline compare</div><div class="step-desc">Premium visual, direct conversion</div></div></div><span class="pill pill-done">Done</span></div>
    </div>
    <div class="notice notice-info" style="margin-top:var(--sp-4);">
      <span class="notice-icon">📍</span>
      Best benchmark for price-forward sales posts with premium visual quality. Less reels — more static sales focus.
    </div>
  </div>
</div>

{{-- Cross-Brand Patterns --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">🔄 Cross-Brand Patterns Emerging</div>
    <div class="card-subtitle">Behaviors found consistently across 2 or more selected competitors in the last 30 days. These are market trends — not individual brand quirks.</div>
  </div>
  <div class="flex flex-col gap-4">
    <div class="panel" style="border-color:rgba(76,119,219,.25); border-left:3px solid var(--blue-bright);">
      <div class="grid grid-2" style="gap:var(--sp-6);">
        <div>
          <div class="section-label" style="color:var(--cyan);">Pattern</div>
          <div style="font-size:14px; font-weight:700; margin-top:var(--sp-2); margin-bottom:var(--sp-2);">Styling reels + immediate product offer</div>
          <div class="insight-item-label">Evidence</div>
          <div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px; line-height:1.6;">Found in Luna Edit (6×) and Atelier Bloom (4×). A reel showing the product in motion is followed within 24–48h by a static or story sales post for the same item.</div>
        </div>
        <div>
          <div class="insight-item-label">Impact</div>
          <div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px; line-height:1.6;">The reel generates awareness and desire. The follow-up post captures the purchase intent. This is a two-step micro-campaign running weekly.</div>
          <div style="margin-top:var(--sp-3);"><div class="insight-item-label">Opportunity for our brand</div><div style="font-size:12.5px; color:var(--green); margin-top:4px; font-weight:600;">High — this exact structure is missing from our content. Can be implemented with existing assets.</div></div>
        </div>
      </div>
    </div>

    <div class="panel" style="border-color:rgba(255,201,92,.25); border-left:3px solid var(--amber);">
      <div class="grid grid-2" style="gap:var(--sp-6);">
        <div>
          <div class="section-label" style="color:var(--amber);">Pattern</div>
          <div style="font-size:14px; font-weight:700; margin-top:var(--sp-2); margin-bottom:var(--sp-2);">Price stated in first 3 words of caption</div>
          <div class="insight-item-label">Evidence</div>
          <div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px; line-height:1.6;">Luna Edit (68% of posts) and Veloura (71% of posts) both lead the caption with price. No competitor buries it or avoids it.</div>
        </div>
        <div>
          <div class="insight-item-label">Impact</div>
          <div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px; line-height:1.6;">Price clarity at the scroll moment removes the friction of having to DM or click through. Buyers self-qualify faster. DM quality is higher when price is already seen.</div>
          <div style="margin-top:var(--sp-3);"><div class="insight-item-label">Opportunity for our brand</div><div style="font-size:12.5px; color:var(--amber); margin-top:4px; font-weight:600;">We show zero price in 30-day posts. This is a quick, zero-cost change with immediate conversion impact.</div></div>
        </div>
      </div>
    </div>

    <div class="panel" style="border-color:rgba(93,232,176,.25); border-left:3px solid var(--green);">
      <div class="grid grid-2" style="gap:var(--sp-6);">
        <div>
          <div class="section-label" style="color:var(--green);">White Space Pattern</div>
          <div style="font-size:14px; font-weight:700; margin-top:var(--sp-2); margin-bottom:var(--sp-2);">No competitor using UGC or social proof</div>
          <div class="insight-item-label">Evidence</div>
          <div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px; line-height:1.6;">Across all 3 selected competitors and 6 additional brands reviewed — zero UGC, customer reposts, or testimonial content in last 30 days.</div>
        </div>
        <div>
          <div class="insight-item-label">Impact</div>
          <div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px; line-height:1.6;">This is an untapped trust signal in the category. For fashion, seeing real customers wearing the product is a proven conversion accelerator. Nobody has claimed this space.</div>
          <div style="margin-top:var(--sp-3);"><div class="insight-item-label">Opportunity for our brand</div><div style="font-size:12.5px; color:var(--green); margin-top:4px; font-weight:600;">First-mover advantage. Easy to start with even 2–3 reposts per month. Differentiates through authenticity.</div></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="flex justify-end">
  <a href="{{ route('gaps') }}" class="btn btn-primary btn-lg">Open Gap Map & Evidence →</a>
</div>

@endsection
