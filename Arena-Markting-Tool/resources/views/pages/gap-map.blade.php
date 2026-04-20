@extends('layouts.app')
@section('title', 'Gap Map & Evidence')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 7 of 16</span>
      <span class="page-eyebrow-phase">Research Phase</span>
    </div>
    <h1 class="page-title">Gap Map & Evidence</h1>
    <p class="page-subtitle">Structured comparison across 6 criteria — each backed by evidence posts from the competitor set. This is the foundation for your idea generation and strategy.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">Export Evidence Pack</button>
    <a href="{{ route('summary') }}" class="btn btn-primary">Open Strategic Summary →</a>
  </div>
</div>

{{-- Gap Table --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Gap Comparison Table</div>
    <div class="card-subtitle">6 criteria. Your brand vs. the market average of 3 selected competitors. Based on last 30 days only.</div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Criteria</th>
          <th>Noir Atelier</th>
          <th>Competitor Avg</th>
          <th>Gap Level</th>
          <th>Priority</th>
          <th>Why It Matters</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <div class="td-label">📹 Reels Usage</div>
            <div class="td-sub">Short-form video volume vs total posts</div>
          </td>
          <td><span style="color:var(--red); font-weight:800;">21%</span></td>
          <td><span style="color:var(--green); font-weight:800;">66%</span></td>
          <td><span class="pill pill-danger pill-no-dot">High Gap</span></td>
          <td><span class="tag tag-red">Priority 1</span></td>
          <td>Reels are the primary discovery mechanism in this category. Without them, new audience growth is severely limited.</td>
        </tr>
        <tr>
          <td>
            <div class="td-label">💰 Offer Clarity</div>
            <div class="td-sub">Price visible in post or caption</div>
          </td>
          <td><span style="color:var(--red); font-weight:800;">0%</span></td>
          <td><span style="color:var(--green); font-weight:800;">58%</span></td>
          <td><span class="pill pill-danger pill-no-dot">High Gap</span></td>
          <td><span class="tag tag-red">Priority 1</span></td>
          <td>Price transparency at scroll-time removes the DM-to-ask step and accelerates purchase decisions significantly.</td>
        </tr>
        <tr>
          <td>
            <div class="td-label">📅 Publishing Frequency</div>
            <div class="td-sub">Average posts per week</div>
          </td>
          <td><span style="color:var(--amber); font-weight:800;">2.5 / wk</span></td>
          <td><span style="color:var(--green); font-weight:800;">5.2 / wk</span></td>
          <td><span class="pill pill-running pill-no-dot">Medium Gap</span></td>
          <td><span class="tag tag-amber">Priority 2</span></td>
          <td>Lower frequency means lower consistent reach. Competitors are visible to the same audience more often every week.</td>
        </tr>
        <tr>
          <td>
            <div class="td-label">👗 Styling Education</div>
            <div class="td-sub">"How to wear" or occasion context</div>
          </td>
          <td><span style="color:var(--amber); font-weight:800;">15%</span></td>
          <td><span style="color:var(--green); font-weight:800;">44%</span></td>
          <td><span class="pill pill-running pill-no-dot">Medium Gap</span></td>
          <td><span class="tag tag-amber">Priority 2</span></td>
          <td>Showing how to wear a product — not just showing it — reduces purchase hesitation and increases the perceived product value.</td>
        </tr>
        <tr>
          <td>
            <div class="td-label">⚡ Story Funnels</div>
            <div class="td-sub">Stories with urgency, polls, or price reveals</div>
          </td>
          <td><span style="color:var(--amber); font-weight:800;">Low</span></td>
          <td><span style="color:var(--green); font-weight:800;">High</span></td>
          <td><span class="pill pill-running pill-no-dot">Medium Gap</span></td>
          <td><span class="tag tag-amber">Priority 2</span></td>
          <td>Competitors use Stories as conversion funnels — urgency, countdown, poll-to-reveal. Our Stories appear to be static reposts only.</td>
        </tr>
        <tr>
          <td>
            <div class="td-label">🌟 Social Proof / UGC</div>
            <div class="td-sub">Customer content or testimonials</div>
          </td>
          <td><span style="color:var(--red); font-weight:800;">None</span></td>
          <td><span style="color:var(--text-secondary); font-weight:800;">Very Low</span></td>
          <td><span class="pill pill-done pill-no-dot">Opportunity</span></td>
          <td><span class="tag tag-green">First-mover</span></td>
          <td>No competitor owns this space. Being the first to consistently publish real customer content creates a trust advantage that's hard to copy quickly.</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

{{-- Top Market Focus Areas --}}
<div class="grid grid-3">
  <div class="card" style="border-color:rgba(255,112,135,.2);">
    <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--red); margin-bottom:var(--sp-3);">#1 Priority Gap</div>
    <div style="font-size:18px; font-weight:800; margin-bottom:var(--sp-3);">🎬 Styling Reels</div>
    <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.7; margin-bottom:var(--sp-4);">Movement + fit + "2–3 ways to wear" is the clearest shared pattern in the competitor set. This is the single most important content format gap to close. It drives discovery, engagement, and conversion simultaneously.</div>
    <div class="flex gap-2 flex-wrap">
      <span class="tag">Luna Edit: 6×/month</span>
      <span class="tag">Atelier Bloom: 4×/month</span>
      <span class="tag">Veloura: 2×/month</span>
    </div>
  </div>

  <div class="card" style="border-color:rgba(255,201,92,.2);">
    <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--amber); margin-bottom:var(--sp-3);">#2 Priority Gap</div>
    <div style="font-size:18px; font-weight:800; margin-bottom:var(--sp-3);">💰 Hero Product + Price</div>
    <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.7; margin-bottom:var(--sp-4);">Top brands push selected SKUs weekly with clear price and urgency framing. A clean product shot with "1,299 EGP — 5 pieces left" outperforms styled editorial shots in comments and DM volume. We have zero of this.</div>
    <div class="flex gap-2 flex-wrap">
      <span class="tag">Luna Edit: 8×/month</span>
      <span class="tag">Veloura: 6×/month</span>
      <span class="tag">Atelier Bloom: 3×/month</span>
    </div>
  </div>

  <div class="card" style="border-color:rgba(93,232,176,.2);">
    <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--green); margin-bottom:var(--sp-3);">#3 Opportunity</div>
    <div style="font-size:18px; font-weight:800; margin-bottom:var(--sp-3);">🌟 Social Proof</div>
    <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.7; margin-bottom:var(--sp-4);">UGC and customer validation is a white space across the entire Egyptian women fashion segment right now. No competitor is doing it consistently. The brand that starts first will own the "trusted by real customers" narrative before anyone else can claim it.</div>
    <div class="flex gap-2 flex-wrap">
      <span class="tag tag-green">Category gap</span>
      <span class="tag tag-green">First-mover advantage</span>
    </div>
  </div>
</div>

{{-- Evidence Posts --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Evidence Library</div>
    <div class="card-subtitle">These posts from the competitor set back up each gap finding. Clickable references for the strategy team.</div>
  </div>
  <div class="grid grid-2" style="gap:var(--sp-4);">

    <div class="evidence-card">
      <div class="evidence-thumb">🎬</div>
      <div class="evidence-content">
        <div class="evidence-title">Luna Edit — Try-On Styling Reel (Top post)</div>
        <div class="evidence-desc">47 comments, strong save behavior. "3 ways to style the ivory wrap dress." Used as primary evidence for the styling reels gap and the two-step reel-to-offer pattern.</div>
        <div class="evidence-tags">
          <span class="tag">Reel</span><span class="tag">Styling</span><span class="tag tag-red">Reels Gap</span>
        </div>
        <a href="#" style="font-size:11.5px; margin-top:var(--sp-2); display:inline-block; color:var(--text-link);">Open evidence post →</a>
      </div>
    </div>

    <div class="evidence-card">
      <div class="evidence-thumb">💰</div>
      <div class="evidence-content">
        <div class="evidence-title">Luna Edit — Hero Product with Price in Caption</div>
        <div class="evidence-desc">Caption opens with "Sand Wrap Set — 1,250 EGP · 4 pieces left." Highest comment-to-follower ratio of the month for this account. Strong evidence for offer clarity gap.</div>
        <div class="evidence-tags">
          <span class="tag">Static</span><span class="tag">Sales</span><span class="tag tag-amber">Offer Clarity Gap</span>
        </div>
        <a href="#" style="font-size:11.5px; margin-top:var(--sp-2); display:inline-block; color:var(--text-link);">Open evidence post →</a>
      </div>
    </div>

    <div class="evidence-card">
      <div class="evidence-thumb">🌸</div>
      <div class="evidence-content">
        <div class="evidence-title">Atelier Bloom — Campaign Carousel Sequence</div>
        <div class="evidence-desc">4-slide carousel showing the same product across different contexts: café, office, sunset. Evidence for occasion-led styling and campaign sequencing. Supports gap in narrative depth.</div>
        <div class="evidence-tags">
          <span class="tag">Carousel</span><span class="tag">Campaign</span><span class="tag tag-amber">Styling Gap</span>
        </div>
        <a href="#" style="font-size:11.5px; margin-top:var(--sp-2); display:inline-block; color:var(--text-link);">Open evidence post →</a>
      </div>
    </div>

    <div class="evidence-card">
      <div class="evidence-thumb">✨</div>
      <div class="evidence-content">
        <div class="evidence-title">Veloura — Story Countdown + Price Reveal</div>
        <div class="evidence-desc">4-story sequence: teaser → poll ("which color?") → reveal → price + link. Evidence for story funnel gap. Shows how a simple story arc drives DM traffic and story replies. Seen 3× this month.</div>
        <div class="evidence-tags">
          <span class="tag">Stories</span><span class="tag">Funnel</span><span class="tag tag-amber">Story Funnel Gap</span>
        </div>
        <a href="#" style="font-size:11.5px; margin-top:var(--sp-2); display:inline-block; color:var(--text-link);">Open evidence post →</a>
      </div>
    </div>

  </div>
</div>

<div class="flex justify-end">
  <a href="{{ route('summary') }}" class="btn btn-primary btn-lg">Open Strategic Summary →</a>
</div>

@endsection
