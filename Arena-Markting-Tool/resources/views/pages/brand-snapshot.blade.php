@extends('layouts.app')
@section('title', 'Brand Snapshot')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 2 of 16</span>
      <span class="page-eyebrow-phase">Research Phase</span>
    </div>
    <h1 class="page-title">Brand Snapshot</h1>
    <p class="page-subtitle">Arena's structured understanding of Noir Atelier — based on Instagram content, website data, and brand signals from the last 30 days.</p>
  </div>
  <div class="page-actions">
    <span class="pill pill-done pill-no-dot">Analysis Complete</span>
    <a href="{{ route('pipeline') }}" class="btn btn-primary">Continue to Pipeline →</a>
  </div>
</div>

{{-- Quick Summary Strip --}}
<div class="card card-accent">
  <div class="card-header" style="margin-bottom:var(--sp-5);">
    <div>
      <div class="card-title">Quick Summary</div>
      <div class="card-subtitle">Arena's one-line read on where this brand stands right now.</div>
    </div>
    <div class="confidence-badge confidence-high">85% Confidence</div>
  </div>
  <div class="grid grid-4" style="gap:var(--sp-4);">
    <div>
      <div class="section-label">Brand</div>
      <div style="font-size:16px; font-weight:800; margin-top:4px;">Noir Atelier</div>
    </div>
    <div>
      <div class="section-label">Category</div>
      <div style="font-size:14px; font-weight:700; margin-top:4px;">Women Fashion — Egypt</div>
    </div>
    <div>
      <div class="section-label">Market</div>
      <div style="margin-top:4px;"><span class="tag">Egypt</span> <span class="tag">MENA</span></div>
    </div>
    <div>
      <div class="section-label">Positioning</div>
      <div style="font-size:13px; font-weight:600; margin-top:4px; color:var(--cyan);">Premium summer elegance for the modern Egyptian woman</div>
    </div>
  </div>
</div>

{{-- Uncertainty Block — shown FIRST as per brief --}}
<div class="card" style="border-color:rgba(255,201,92,.18); background:linear-gradient(135deg,rgba(255,201,92,.04),var(--bg-elevated));">
  <div class="card-header">
    <div>
      <div class="card-title" style="color:var(--amber);">⚠️ What Arena Is Not Sure About</div>
      <div class="card-subtitle">These are gaps in the data. The team should verify or accept the uncertainty before moving forward.</div>
    </div>
    <span class="pill pill-running pill-no-dot">4 Gaps Found</span>
  </div>
  <div class="flex flex-col gap-3">
    <div class="uncertainty-item">
      <div class="uncertainty-icon">👁️</div>
      <div>
        <div class="uncertainty-title">Stories visibility unclear</div>
        <div class="uncertainty-desc">Arena cannot fully scan Stories history. Story frequency and funnel logic are estimated from indirect signals only. This may understate engagement behavior.</div>
      </div>
    </div>
    <div class="uncertainty-item">
      <div class="uncertainty-icon">💰</div>
      <div>
        <div class="uncertainty-title">Pricing confidence is medium</div>
        <div class="uncertainty-desc">Website product pages were partially accessible. Some SKUs and price variants may be missing. Price range estimated at 899–1699 EGP but upper end is uncertain.</div>
      </div>
    </div>
    <div class="uncertainty-item">
      <div class="uncertainty-icon">👥</div>
      <div>
        <div class="uncertainty-title">Audience clues are incomplete</div>
        <div class="uncertainty-desc">No direct demographic data available. Audience profile is inferred from caption language, post themes, and visible comment patterns. Actual audience age and location are estimated.</div>
      </div>
    </div>
    <div class="uncertainty-item">
      <div class="uncertainty-icon">🌐</div>
      <div>
        <div class="uncertainty-title">Website structure is partially mapped</div>
        <div class="uncertainty-desc">Some category pages timed out during scanning. 3 of 7 estimated categories were fully read. The product base may be incomplete.</div>
      </div>
    </div>
  </div>
</div>

{{-- Core Insights --}}
<div class="grid grid-2">

  {{-- Brand Identity --}}
  <div class="insight-block">
    <div class="insight-block-header">
      <span class="insight-block-icon">🎨</span>
      <span class="insight-block-title">Brand Identity</span>
    </div>
    <div class="insight-block-items">
      <div class="insight-item">
        <div class="insight-item-label">Visual Tone</div>
        <div class="insight-item-value">Neutral palette — ivory, sand, and mocha. Minimal styling. Studio-grade photography with a premium feel.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Brand Personality</div>
        <div class="insight-item-value">Elegant and restrained. Aspirational but accessible. Not loud. Speaks to occasion-conscious women aged 24–38.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Positioning Language</div>
        <div class="insight-item-value">Bio and captions emphasize "effortless style" and "quality that speaks." Minimal Arabic. Primarily English-language brand voice.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Seasonal Emphasis</div>
        <div class="insight-item-value">Strong summer focus. Linen and lightweight fabrics dominate visible product imagery. Clear warm-weather editorial direction.</div>
      </div>
    </div>
  </div>

  {{-- Content Behavior --}}
  <div class="insight-block">
    <div class="insight-block-header">
      <span class="insight-block-icon">📱</span>
      <span class="insight-block-title">Content Behavior (Last 30 Days)</span>
    </div>
    <div class="insight-block-items">
      <div class="insight-item">
        <div class="insight-item-label">Publishing Rhythm</div>
        <div class="insight-item-value">Approximately 2–3 posts per week. Inconsistent. No visible publish pattern or day-of-week strategy.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Content Format Mix</div>
        <div style="margin-top:var(--sp-3);">
          <div class="bar-label-row"><strong>Static Posts</strong> <span>62%</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:62%"></div></div>
          <div class="bar-label-row" style="margin-top:var(--sp-3);"><strong>Reels</strong> <span style="color:var(--red);">21% — Low</span></div>
          <div class="bar-track"><div class="bar-fill red" style="width:21%"></div></div>
          <div class="bar-label-row" style="margin-top:var(--sp-3);"><strong>Carousels</strong> <span>17%</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:17%"></div></div>
        </div>
      </div>
      <div class="insight-item" style="margin-top:var(--sp-2);">
        <div class="insight-item-label">Caption Style</div>
        <div class="insight-item-value">Short, elegant. Product-led but light on conversion pressure. No price in captions visible in last 30 days. Low CTA usage.</div>
      </div>
    </div>
  </div>

  {{-- Commercial Signals --}}
  <div class="insight-block">
    <div class="insight-block-header">
      <span class="insight-block-icon">💼</span>
      <span class="insight-block-title">Commercial Signals</span>
    </div>
    <div class="insight-block-items">
      <div class="insight-item">
        <div class="insight-item-label">Price Range (Estimated)</div>
        <div class="insight-item-value" style="color:var(--cyan); font-weight:700;">899 – 1,699 EGP</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Price Tier</div>
        <div class="insight-item-value">Upper mid-market. Not luxury, not fast fashion. Competing in the premium local segment.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Product Categories Detected</div>
        <div style="margin-top:var(--sp-2); display:flex; gap:var(--sp-2); flex-wrap:wrap;">
          <span class="tag">Dresses</span>
          <span class="tag">Sets</span>
          <span class="tag">Tops</span>
          <span class="tag">Linen</span>
          <span class="tag tag-amber">Accessories (partial)</span>
        </div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Sales Pressure Visible</div>
        <div class="insight-item-value">Low. No visible urgency language, countdown logic, or stock-level communication in the last 30 days.</div>
      </div>
    </div>
  </div>

  {{-- Audience Clues --}}
  <div class="insight-block">
    <div class="insight-block-header">
      <span class="insight-block-icon">👥</span>
      <span class="insight-block-title">Audience Clues</span>
    </div>
    <div class="insight-block-items">
      <div class="insight-item">
        <div class="insight-item-label">Estimated Age Range</div>
        <div class="insight-item-value">24–38 years. Inferred from caption language, occasion framing, and visible comment style.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Lifestyle Signals</div>
        <div class="insight-item-value">Office-adjacent, social events, brunch culture. The audience cares about looking put-together without over-styling.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Engagement Tone</div>
        <div class="insight-item-value">Positive but moderate volume. Comments trend toward compliments on the product rather than styling questions or strong purchase intent language.</div>
      </div>
      <div class="insight-item">
        <div class="insight-item-label">Geography</div>
        <div class="insight-item-value">
          <span class="tag">Cairo (primary)</span>
          <span class="tag">Alex</span>
          <span class="tag tag-amber">Gulf — partial signal</span>
        </div>
      </div>
    </div>
  </div>

</div>

{{-- Smart Interpretation --}}
<div class="card" style="border-color:var(--border-accent); background:linear-gradient(135deg,rgba(76,119,219,.06),var(--bg-elevated));">
  <div class="card-header">
    <div>
      <div class="card-title">🧠 Smart Interpretation</div>
      <div class="card-subtitle">What this data means in context. What Arena thinks is happening — and what the first priority probably is.</div>
    </div>
  </div>
  <div class="grid grid-3" style="gap:var(--sp-5);">
    <div>
      <div class="section-label" style="color:var(--cyan);">Where the brand stands</div>
      <div style="font-size:13px; color:var(--text-secondary); line-height:1.7; margin-top:var(--sp-2);">
        Noir Atelier has strong visual consistency and clear premium positioning, but is operating below the content velocity of its most direct competitors. The brand has good ingredients but is not fully leveraging them commercially.
      </div>
    </div>
    <div>
      <div class="section-label" style="color:var(--amber);">First likely weakness</div>
      <div style="font-size:13px; color:var(--text-secondary); line-height:1.7; margin-top:var(--sp-2);">
        The gap between beautiful product photography and actual conversion-oriented content is the most visible issue. Competitors are directly communicating price, availability, and styling context — this brand is not doing that.
      </div>
    </div>
    <div>
      <div class="section-label" style="color:var(--green);">Biggest immediate opportunity</div>
      <div style="font-size:13px; color:var(--text-secondary); line-height:1.7; margin-top:var(--sp-2);">
        Reels with styling context, hero product pushes with clear price communication, and consistent weekly publishing could close the competitive gap significantly within 30 days without requiring new product shoots.
      </div>
    </div>
  </div>
</div>

<div class="flex justify-end" style="margin-top:var(--sp-2);">
  <a href="{{ route('pipeline') }}" class="btn btn-primary btn-lg">Continue to Research Pipeline →</a>
</div>

@endsection
