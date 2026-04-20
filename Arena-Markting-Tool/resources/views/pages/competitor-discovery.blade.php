@extends('layouts.app')
@section('title', 'Competitor Discovery')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 4 of 16</span>
      <span class="page-eyebrow-phase">Research Phase</span>
    </div>
    <h1 class="page-title">Competitor Discovery</h1>
    <p class="page-subtitle">Arena suggests your market set based on match dimensions — not arbitrary scores. Review each brand, then manually confirm which ones you want analyzed deeply.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">Auto-Select Top 3</button>
    <a href="{{ route('deep-dive') }}" class="btn btn-primary">Open Deep Dive →</a>
  </div>
</div>

{{-- Metrics --}}
<div class="metrics-row">
  <div class="metric-card">
    <div class="metric-label">Brands Found</div>
    <div class="metric-value blue">12</div>
    <div class="metric-meta">After category + market filtering</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">High Match</div>
    <div class="metric-value green">3</div>
    <div class="metric-meta">Strong positioning & content overlap</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Medium Match</div>
    <div class="metric-value amber">6</div>
    <div class="metric-meta">Partial overlap — worth reviewing</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Selected for Deep Dive</div>
    <div class="metric-value">3</div>
    <div class="metric-meta">Team selection required below</div>
  </div>
</div>

<div class="notice notice-amber">
  <span class="notice-icon">🎯</span>
  <div><strong>Human selection required.</strong> Arena suggests — you decide. Choose the competitors that feel genuinely relevant. The deep analysis only runs on brands you confirm. All data is based on the <strong>last 30 days</strong> of activity.</div>
</div>

{{-- Filter Bar --}}
<div class="card" style="padding:var(--sp-4) var(--sp-5);">
  <div class="filter-bar">
    <div class="filter-search">
      <span>🔍</span>
      <input type="text" placeholder="Search competitors...">
    </div>
    <div class="filter-chip active">Category: Women Fashion</div>
    <div class="filter-chip active">Followers: 30K–300K</div>
    <div class="filter-chip">Content: Reels-heavy</div>
    <div class="filter-chip">Price: Mid-Premium</div>
    <div class="filter-chip">Market: Egypt</div>
    <div style="margin-left:auto; font-size:12px; color:var(--text-secondary);">Showing 4 of 12</div>
  </div>
</div>

{{-- Competitor Cards Grid --}}
<div class="grid grid-2" style="gap:var(--sp-5);">

  {{-- Luna Edit --}}
  <div class="competitor-card selected">
    <div class="competitor-card-header">
      <div class="competitor-avatar">👗</div>
      <div>
        <div class="competitor-name">Luna Edit</div>
        <div class="competitor-type">Premium local womenswear · Cairo</div>
        <div style="margin-top:var(--sp-2); display:flex; gap:var(--sp-2);">
          <span class="tag tag-green">High Match</span>
          <span class="tag">184K followers</span>
        </div>
      </div>
      <button class="competitor-select-btn">✓ Selected</button>
    </div>

    <div class="divider"></div>

    <div class="section-label" style="margin-bottom:var(--sp-3);">Match Dimensions (Last 30 Days)</div>
    <div class="competitor-matches">
      <div class="match-row">
        <div class="match-row-label">Positioning match</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:90%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Price tier similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:85%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Audience similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:80%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Visual similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:70%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Content strategy</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:88%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Sales behavior</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:92%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
    </div>

    <div class="divider"></div>
    <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap;">
      <span class="tag">Styling reels</span>
      <span class="tag">Price-forward posts</span>
      <span class="tag">6 posts/week</span>
      <span class="tag">6.2% engagement</span>
    </div>
    <div style="font-size:12px; color:var(--text-secondary); margin-top:var(--sp-3); line-height:1.6;">
      Heavy reels user. Dominates the styling-led content space in this category. Most direct and dangerous competitor — especially on reels execution.
    </div>
  </div>

  {{-- Atelier Bloom --}}
  <div class="competitor-card selected">
    <div class="competitor-card-header">
      <div class="competitor-avatar">🌸</div>
      <div>
        <div class="competitor-name">Atelier Bloom</div>
        <div class="competitor-type">Contemporary womenswear · Cairo</div>
        <div style="margin-top:var(--sp-2); display:flex; gap:var(--sp-2);">
          <span class="tag tag-green">High Match</span>
          <span class="tag">96K followers</span>
        </div>
      </div>
      <button class="competitor-select-btn">✓ Selected</button>
    </div>

    <div class="divider"></div>

    <div class="section-label" style="margin-bottom:var(--sp-3);">Match Dimensions (Last 30 Days)</div>
    <div class="competitor-matches">
      <div class="match-row">
        <div class="match-row-label">Positioning match</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:82%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Price tier similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:78%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Audience similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:85%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Visual similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:80%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Hero product focus</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:65%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Theme overlap</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:88%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
    </div>

    <div class="divider"></div>
    <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap;">
      <span class="tag">Campaign sequencing</span>
      <span class="tag">Story arcs</span>
      <span class="tag">5 posts/week</span>
      <span class="tag">5.5% engagement</span>
    </div>
    <div style="font-size:12px; color:var(--text-secondary); margin-top:var(--sp-3); line-height:1.6;">
      Stronger narrative and campaign structure than others. Uses carousels for storytelling with above-average visual quality and thematic consistency.
    </div>
  </div>

  {{-- Veloura --}}
  <div class="competitor-card selected">
    <div class="competitor-card-header">
      <div class="competitor-avatar">✨</div>
      <div>
        <div class="competitor-name">Veloura</div>
        <div class="competitor-type">Mid-premium fashion · Cairo / Alex</div>
        <div style="margin-top:var(--sp-2); display:flex; gap:var(--sp-2);">
          <span class="tag tag-amber">Medium Match</span>
          <span class="tag">121K followers</span>
        </div>
      </div>
      <button class="competitor-select-btn">✓ Selected</button>
    </div>

    <div class="divider"></div>

    <div class="section-label" style="margin-bottom:var(--sp-3);">Match Dimensions (Last 30 Days)</div>
    <div class="competitor-matches">
      <div class="match-row">
        <div class="match-row-label">Positioning match</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:65%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Price tier similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:80%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Audience similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:60%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Visual similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:78%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Posting behavior</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:55%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Sales behavior</div>
        <div class="match-bar-wrap"><div class="match-bar-fill high" style="width:82%"></div></div>
        <div class="match-score-label match-high">High</div>
      </div>
    </div>

    <div class="divider"></div>
    <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap;">
      <span class="tag">Editorial visual</span>
      <span class="tag">Neutral palette</span>
      <span class="tag">4 posts/week</span>
      <span class="tag">4.1% engagement</span>
    </div>
    <div style="font-size:12px; color:var(--text-secondary); margin-top:var(--sp-3); line-height:1.6;">
      Premium visual quality and strong price-forward hero posts. Weaker on reels but very clean on sales-focused static content. Good benchmark for conversion copy.
    </div>
  </div>

  {{-- Theory Muse — not selected --}}
  <div class="competitor-card">
    <div class="competitor-card-header">
      <div class="competitor-avatar">💎</div>
      <div>
        <div class="competitor-name">Theory Muse</div>
        <div class="competitor-type">Aspirational womenswear · Cairo</div>
        <div style="margin-top:var(--sp-2); display:flex; gap:var(--sp-2);">
          <span class="tag tag-amber">Medium Match</span>
          <span class="tag">211K followers</span>
        </div>
      </div>
      <button class="competitor-select-btn">Select</button>
    </div>

    <div class="divider"></div>

    <div class="section-label" style="margin-bottom:var(--sp-3);">Match Dimensions (Last 30 Days)</div>
    <div class="competitor-matches">
      <div class="match-row">
        <div class="match-row-label">Positioning match</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:55%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Price tier similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill low" style="width:40%"></div></div>
        <div class="match-score-label match-low">Low</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Audience similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:60%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Visual similarity</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:65%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Content strategy</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:58%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
      <div class="match-row">
        <div class="match-row-label">Sales behavior</div>
        <div class="match-bar-wrap"><div class="match-bar-fill medium" style="width:62%"></div></div>
        <div class="match-score-label match-medium">Medium</div>
      </div>
    </div>

    <div class="divider"></div>
    <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap;">
      <span class="tag">Studio photography</span>
      <span class="tag">Luxury feel</span>
      <span class="tag">7 posts/week</span>
      <span class="tag">4.8% engagement</span>
    </div>
    <div style="font-size:12px; color:var(--text-secondary); margin-top:var(--sp-3); line-height:1.6;">
      Slightly higher price point — operates one tier above. Useful as an aspirational benchmark but not a direct competitor for product or price comparison.
    </div>
  </div>

</div>

<div class="notice notice-info" style="margin-top:var(--sp-2);">
  <span class="notice-icon">💡</span>
  <div>3 competitors selected: <strong>Luna Edit, Atelier Bloom, Veloura.</strong> Arena will run a full strategy and content analysis on these three brands. This takes approximately 8 minutes.</div>
</div>

<div class="flex justify-end">
  <a href="{{ route('deep-dive') }}" class="btn btn-primary btn-lg">Start Deep Dive on Selected →</a>
</div>

@endsection
