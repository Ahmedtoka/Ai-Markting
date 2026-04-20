@extends('layouts.app')
@section('title', 'Ideas Engine')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 10 of 16</span>
      <span class="page-eyebrow-phase">Strategy Phase</span>
    </div>
    <h1 class="page-title">Ideas Engine</h1>
    <p class="page-subtitle">Arena generated content ideas based on your gap analysis, competitor patterns, and selected product base. Each idea has a primary product and optional supporting products. Select the ones you want to move forward.</p>
  </div>
  <div class="page-actions">
    <span class="pill pill-info pill-no-dot">14 Ideas Generated</span>
    <a href="{{ route('ranking') }}" class="btn btn-primary">Rank Selected Ideas →</a>
  </div>
</div>

{{-- Filter --}}
<div class="filter-bar">
  <div class="filter-search">
    <span>🔍</span>
    <input type="text" placeholder="Search ideas...">
  </div>
  <div class="filter-chip active">All Formats</div>
  <div class="filter-chip">🎬 Reels</div>
  <div class="filter-chip">📸 Static</div>
  <div class="filter-chip">🎞️ Carousel</div>
  <div class="filter-chip">📖 Stories</div>
  <div class="filter-chip active">All Goals</div>
  <div class="filter-chip">💰 Sales</div>
  <div class="filter-chip">👀 Awareness</div>
  <div class="filter-chip">💬 Engagement</div>
  <div style="margin-left:auto; font-size:12px; color:var(--text-secondary);">3 selected</div>
</div>

<div class="grid grid-3" style="gap:var(--sp-5);">

  {{-- Left column: High Impact Ideas --}}
  <div style="grid-column: span 2;">
    <div class="section-label" style="margin-bottom:var(--sp-3);">High Impact Ideas</div>
    <div class="flex flex-col gap-4">

      {{-- Idea 1 --}}
      <div class="idea-card selected">
        <div class="idea-card-header">
          <div class="idea-card-check">✓</div>
          <div>
            <div class="idea-card-title">🎬 Reel — "3 ways to style the Ivory Linen Dress"</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Reel</span>
              <span class="tag tag-green">Impact: High</span>
              <span class="tag">Effort: Medium</span>
              <span class="tag">Goal: Sales + Awareness</span>
            </div>
          </div>
        </div>
        <div class="idea-card-desc">
          Directly addresses the #1 gap — reels usage. Shows the hero dress in 3 distinct contexts: casual Saturday, office lunch, evening out. Movement + fit + styling rationale in each look. This is the exact format Luna Edit uses for their highest-engagement posts.
        </div>

        <div class="idea-products">
          <div class="idea-products-label">Products</div>
          <div class="idea-product-primary">Ivory Linen Summer Dress (1,299 EGP) — Primary</div>
          <div class="idea-product-secondary">Supporting: Soft White Shirt (layering look) · Suggested accessories context</div>
        </div>

        <div class="idea-meta-row">
          <span class="tag tag-green">Source: Luna Edit pattern</span>
          <span class="tag">Gap: Reels usage</span>
          <a href="#" style="font-size:11.5px;">View competitor reference →</a>
        </div>
      </div>

      {{-- Idea 2 --}}
      <div class="idea-card selected">
        <div class="idea-card-header">
          <div class="idea-card-check">✓</div>
          <div>
            <div class="idea-card-title">📸 Static — Limited Summer Drop: Mocha Occasion Dress</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Static</span>
              <span class="tag tag-green">Impact: High</span>
              <span class="tag tag-green">Effort: Low</span>
              <span class="tag">Goal: Sales / Conversion</span>
            </div>
          </div>
        </div>
        <div class="idea-card-desc">
          Clean product shot with price in first line of caption ("Light Mocha Dress — 1,699 EGP · Limited pieces"). Scarcity framing + direct DM CTA. Directly addresses the offer clarity gap. No new shoot needed — uses existing product photography.
        </div>

        <div class="idea-products">
          <div class="idea-products-label">Products</div>
          <div class="idea-product-primary">Light Mocha Occasion Dress (1,699 EGP) — Primary</div>
          <div class="idea-product-secondary">Supporting: None — single product sales focus</div>
        </div>

        <div class="idea-meta-row">
          <span class="tag tag-amber">Source: Veloura hero post pattern</span>
          <span class="tag">Gap: Offer clarity</span>
          <a href="#" style="font-size:11.5px;">View competitor reference →</a>
        </div>
      </div>

      {{-- Idea 3 --}}
      <div class="idea-card selected">
        <div class="idea-card-header">
          <div class="idea-card-check">✓</div>
          <div>
            <div class="idea-card-title">📖 Story Set — Poll to Price Reveal Funnel</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Stories</span>
              <span class="tag">Impact: Medium</span>
              <span class="tag tag-green">Effort: Low</span>
              <span class="tag">Goal: Engagement + Conversion</span>
            </div>
          </div>
        </div>
        <div class="idea-card-desc">
          4-story arc: Story 1 = product teaser · Story 2 = "Which color?" poll · Story 3 = reveal + styling note · Story 4 = price + DM CTA. Uses the Veloura story funnel pattern. Drives engagement before the sale instead of going straight to conversion.
        </div>

        <div class="idea-products">
          <div class="idea-products-label">Products</div>
          <div class="idea-product-primary">Sand Beige Wrap Set (1,499 EGP) — Primary</div>
          <div class="idea-product-secondary">Supporting: Ivory Linen Dress (alternative color option in poll)</div>
        </div>

        <div class="idea-meta-row">
          <span class="tag">Source: Veloura story arc</span>
          <span class="tag">Gap: Story funnels</span>
          <a href="#" style="font-size:11.5px;">View competitor reference →</a>
        </div>
      </div>

      <div class="section-label" style="margin-top:var(--sp-2);">Additional Ideas</div>

      {{-- Idea 4 --}}
      <div class="idea-card">
        <div class="idea-card-header">
          <div class="idea-card-check"></div>
          <div>
            <div class="idea-card-title">🎬 Reel — "Brunch to dinner: one outfit, two ways"</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Reel</span>
              <span class="tag tag-green">Impact: High</span>
              <span class="tag">Effort: Medium</span>
              <span class="tag">Goal: Awareness + Sales</span>
            </div>
          </div>
        </div>
        <div class="idea-card-desc">
          Occasion-led day-to-night transition reel. Same product, two completely different looks. Strong Instagram Explore potential based on Luna Edit patterns showing this type drives above-average shares and saves.
        </div>
        <div class="idea-products">
          <div class="idea-products-label">Products</div>
          <div class="idea-product-primary">Sand Beige Wrap Set (1,499 EGP) — Primary</div>
          <div class="idea-product-secondary">Supporting: Soft White Shirt · Layering piece visible in daytime look</div>
        </div>
        <div class="idea-meta-row">
          <span class="tag">Source: Luna Edit occasion pattern</span>
          <span class="tag">Gap: Styling education</span>
        </div>
      </div>

      {{-- Idea 5 --}}
      <div class="idea-card">
        <div class="idea-card-header">
          <div class="idea-card-check"></div>
          <div>
            <div class="idea-card-title">🎞️ Carousel — "Summer outfit guide: 5 looks from your closet"</div>
            <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Carousel</span>
              <span class="tag">Impact: Medium</span>
              <span class="tag">Effort: Medium</span>
              <span class="tag">Goal: Awareness + Saves</span>
            </div>
          </div>
        </div>
        <div class="idea-card-desc">
          5-slide carousel with one look per slide, each featuring a different product combination. Strong save and share behavior expected. Inspired by Atelier Bloom's campaign carousel approach adapted for summer content.
        </div>
        <div class="idea-products">
          <div class="idea-products-label">Products</div>
          <div class="idea-product-primary">Ivory Linen Dress — Primary (slide 1 & 3)</div>
          <div class="idea-product-secondary">Supporting: Sand Beige Set · Soft White Shirt · Mocha Occasion Dress</div>
        </div>
        <div class="idea-meta-row">
          <span class="tag">Source: Atelier Bloom carousel</span>
          <span class="tag">Gap: Content depth</span>
        </div>
      </div>

    </div>
  </div>

  {{-- Right column: Reference Logic --}}
  <div style="display:flex; flex-direction:column; gap:var(--sp-5);">
    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-4);">📚 Why These Ideas Exist</div>
      <div class="flex flex-col gap-3">
        <div class="panel" style="border-color:rgba(76,119,219,.2);">
          <div class="section-label" style="margin-bottom:var(--sp-2);">Gap-Driven</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.65;">Every idea is tied to at least one of the 6 gaps identified in the Gap Map. No random brainstorming.</div>
        </div>
        <div class="panel" style="border-color:rgba(255,201,92,.2);">
          <div class="section-label" style="margin-bottom:var(--sp-2);">Competitor-Backed</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.65;">Each idea has a competitor evidence reference. The format is proven in your market — not theoretical.</div>
        </div>
        <div class="panel" style="border-color:rgba(93,232,176,.2);">
          <div class="section-label" style="margin-bottom:var(--sp-2);">Product-Linked</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.65;">Every idea has a primary product and optional supporting products. No abstract concepts — each idea can go directly to a shoot brief.</div>
        </div>
        <div class="panel">
          <div class="section-label" style="margin-bottom:var(--sp-2);">Multi-Product Logic</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.65;">Ideas can feature multiple products from your catalog. This mirrors how top competitors create "outfit" content — not just single-product posts.</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-4);">📊 Selection Summary</div>
      <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between panel">
          <span style="font-size:12.5px;">Selected ideas</span>
          <span style="font-weight:800; color:var(--green);">3</span>
        </div>
        <div class="flex items-center justify-between panel">
          <span style="font-size:12.5px;">Products covered</span>
          <span style="font-weight:800; color:var(--cyan);">3 primary</span>
        </div>
        <div class="flex items-center justify-between panel">
          <span style="font-size:12.5px;">Formats</span>
          <span style="font-weight:800;">Reel · Static · Stories</span>
        </div>
        <div class="flex items-center justify-between panel">
          <span style="font-size:12.5px;">Goals covered</span>
          <span style="font-weight:800;">Sales · Engagement</span>
        </div>
        <a href="{{ route('ranking') }}" class="btn btn-primary" style="margin-top:var(--sp-2); justify-content:center;">Rank These 3 Ideas →</a>
      </div>
    </div>
  </div>

</div>

@endsection
