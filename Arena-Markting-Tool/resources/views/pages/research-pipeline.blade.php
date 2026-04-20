@extends('layouts.app')
@section('title', 'Research Pipeline')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 3 of 16</span>
      <span class="page-eyebrow-phase">Research Phase</span>
    </div>
    <h1 class="page-title">Research Pipeline</h1>
    <p class="page-subtitle">Arena runs a staged research workflow. Each step has a clear purpose, a source, and a visible output. The team can see exactly what is happening — and why.</p>
  </div>
  <div class="page-actions">
    <span class="pill pill-running">Research Running</span>
    <a href="{{ route('discovery') }}" class="btn btn-primary">Open Competitor Discovery →</a>
  </div>
</div>

{{-- Live Status Metrics --}}
<div class="metrics-row">
  <div class="metric-card">
    <div class="metric-label">Current Stage</div>
    <div class="metric-value blue">2 / 3</div>
    <div class="metric-meta">Brand Intelligence · Step 4 running</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Time Remaining</div>
    <div class="metric-value">~14 min</div>
    <div class="metric-meta">Competitor deep scan pending</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Sources Connected</div>
    <div class="metric-value green">3</div>
    <div class="metric-meta">Instagram · Website · Google Business</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Competitor Candidates</div>
    <div class="metric-value">12</div>
    <div class="metric-meta">3 high match · 6 medium match</div>
  </div>
</div>

<div class="grid grid-2">

  {{-- Pipeline Stages --}}
  <div style="display:flex; flex-direction:column; gap:var(--sp-5);">

    {{-- Stage 1: Brand Intelligence --}}
    <div class="stage-group">
      <div class="stage-header">
        <div class="stage-icon" style="background:var(--green-bg); color:var(--green);">✅</div>
        <div>
          <div class="stage-name">Stage 1 — Brand Intelligence</div>
          <div class="stage-desc">Reading and structuring your brand's current state. All steps complete.</div>
        </div>
        <div style="margin-left:auto;"><span class="pill pill-done pill-no-dot">3 / 3 Done</span></div>
      </div>
      <div class="stage-steps">
        <div class="step-item done">
          <div class="step-left">
            <div class="step-num">1</div>
            <div>
              <div class="step-title">Read brand bio & page identity</div>
              <div class="step-desc">Extracted category, positioning language, audience hints, and local market signals.</div>
              <div class="step-source-row">
                <span class="step-source">📸 Instagram</span>
                <span class="step-source">🌐 Website</span>
              </div>
              <div class="step-output">
                <div class="step-output-label">Output</div>
                Premium feminine brand · neutral palette · occasion-led · Cairo primary market.
              </div>
            </div>
          </div>
          <span class="pill pill-done">Done</span>
        </div>

        <div class="step-item done">
          <div class="step-left">
            <div class="step-num">2</div>
            <div>
              <div class="step-title">Scan Instagram content (last 30 days)</div>
              <div class="step-desc">Analyzed 34 posts — format type, caption patterns, posting frequency, and engagement visibility.</div>
              <div class="step-source-row">
                <span class="step-source">📸 Instagram</span>
              </div>
              <div class="step-output">
                <div class="step-output-label">Output</div>
                Static-dominant (62%) · Low reels (21%) · 2–3 posts/week · no price communication visible.
              </div>
            </div>
          </div>
          <span class="pill pill-done">Done</span>
        </div>

        <div class="step-item done">
          <div class="step-left">
            <div class="step-num">3</div>
            <div>
              <div class="step-title">Pull website products & prices</div>
              <div class="step-desc">Extracted product categories, price range, hero items, and seasonal emphasis.</div>
              <div class="step-source-row">
                <span class="step-source">🌐 Website</span>
              </div>
              <div class="step-output">
                <div class="step-output-label">Output</div>
                12 products detected · Price range 899–1,699 EGP · Hero: Ivory Linen Dress, Mocha Occasion Dress.
              </div>
            </div>
          </div>
          <span class="pill pill-done">Done</span>
        </div>
      </div>
    </div>

    {{-- Stage 2: Market Research --}}
    <div class="stage-group">
      <div class="stage-header">
        <div class="stage-icon" style="background:var(--amber-bg); color:var(--amber);">⚡</div>
        <div>
          <div class="stage-name">Stage 2 — Market Research</div>
          <div class="stage-desc">Discovering and analyzing the competitive landscape. Running now.</div>
        </div>
        <div style="margin-left:auto;"><span class="pill pill-running pill-no-dot">2 / 4 Running</span></div>
      </div>
      <div class="stage-steps">
        <div class="step-item done">
          <div class="step-left">
            <div class="step-num">4</div>
            <div>
              <div class="step-title">Build brand snapshot summary</div>
              <div class="step-desc">Synthesized all brand signals into a structured snapshot before competitor mapping begins.</div>
              <div class="step-source-row">
                <span class="step-source">Mixed</span>
              </div>
              <div class="step-output">
                <div class="step-output-label">Output</div>
                Brand snapshot complete. Confidence: 85%. 4 uncertainty gaps noted.
              </div>
            </div>
          </div>
          <span class="pill pill-done">Done</span>
        </div>

        <div class="step-item active">
          <div class="step-left">
            <div class="step-num">5</div>
            <div>
              <div class="step-title">Discover competitor candidates</div>
              <div class="step-desc">Searching for similar brands using aesthetic, category, price tier, and content behavior alignment. Based on last 30 days only.</div>
              <div class="step-source-row">
                <span class="step-source">📸 Instagram</span>
                <span class="step-source">Mixed</span>
              </div>
            </div>
          </div>
          <span class="pill pill-running">Running</span>
        </div>

        <div class="step-item">
          <div class="step-left">
            <div class="step-num">6</div>
            <div>
              <div class="step-title">Analyze selected competitors</div>
              <div class="step-desc">Deep analysis of the team's manually selected competitor set. Runs after human selection is confirmed.</div>
              <div class="step-source-row">
                <span class="step-source">📸 Instagram</span>
              </div>
            </div>
          </div>
          <span class="pill pill-queued pill-no-dot">Action Required</span>
        </div>

        <div class="step-item">
          <div class="step-left">
            <div class="step-num">7</div>
            <div>
              <div class="step-title">Cross-brand pattern analysis</div>
              <div class="step-desc">Compare all selected competitors for shared behaviors, patterns, and market movements in the last 30 days.</div>
              <div class="step-source-row">
                <span class="step-source">Mixed</span>
              </div>
            </div>
          </div>
          <span class="pill pill-queued pill-no-dot">Queued</span>
        </div>
      </div>
    </div>

    {{-- Stage 3: Intelligence Synthesis --}}
    <div class="stage-group">
      <div class="stage-header">
        <div class="stage-icon" style="background:rgba(255,255,255,.05); color:var(--text-muted);">🔒</div>
        <div>
          <div class="stage-name">Stage 3 — Intelligence Synthesis</div>
          <div class="stage-desc">Gap mapping, ideation, and opportunity briefing. Starts after Stage 2 is complete.</div>
        </div>
        <div style="margin-left:auto;"><span class="pill pill-queued pill-no-dot">Locked</span></div>
      </div>
      <div class="stage-steps">
        <div class="step-item" style="opacity:.55;">
          <div class="step-left">
            <div class="step-num">8</div>
            <div>
              <div class="step-title">Build gap map & evidence library</div>
              <div class="step-desc">Compare brand against competitor set across 6 fixed criteria. Collect evidence posts.</div>
              <div class="step-source-row"><span class="step-source">Mixed</span></div>
            </div>
          </div>
          <span class="pill pill-queued pill-no-dot">Queued</span>
        </div>
        <div class="step-item" style="opacity:.55;">
          <div class="step-left">
            <div class="step-num">9</div>
            <div>
              <div class="step-title">Generate strategic summary & idea base</div>
              <div class="step-desc">Prepare product-linked content opportunities, gap priorities, and the posting plan foundation.</div>
              <div class="step-source-row"><span class="step-source">Mixed</span></div>
            </div>
          </div>
          <span class="pill pill-queued pill-no-dot">Queued</span>
        </div>
      </div>
    </div>

  </div>

  {{-- Live Notes --}}
  <div style="display:flex; flex-direction:column; gap:var(--sp-5);">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Live Research Notes</div>
        <span class="pill pill-running pill-no-dot">Updating</span>
      </div>
      <div class="card-subtitle" style="margin-bottom:var(--sp-4);">These notes update as each step completes. They surface what Arena is finding in real time.</div>
      <div class="flex flex-col gap-3">
        <div class="panel" style="border-color:rgba(93,232,176,.15);">
          <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--green); margin-bottom:6px;">Brand Direction Found</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Premium feminine summerwear with a neutral palette and event/casual crossover. Elegant but commercially underutilized online.</div>
        </div>
        <div class="panel" style="border-color:rgba(255,112,135,.15);">
          <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--red); margin-bottom:6px;">Weakness Detected</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Reels volume is critically low versus high-performing peers in this fashion segment. Competitors posting 4–7 reels per week. This brand: 1–2.</div>
        </div>
        <div class="panel" style="border-color:rgba(76,119,219,.2);">
          <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--cyan); margin-bottom:6px;">Price Signal</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Most products cluster around 899–1,699 EGP. Clear upper mid-market territory. Price is not communicated in Instagram captions — a missed conversion lever.</div>
        </div>
        <div class="panel" style="border-color:rgba(255,201,92,.15);">
          <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--amber); margin-bottom:6px;">Competitor Clue (early)</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Strongest likely competitors are combining try-on styling reels with price-forward hero posts and direct sales CTAs. Pattern is consistent across 4 brands found so far.</div>
        </div>
        <div class="panel" style="border-color:rgba(93,232,176,.15);">
          <div style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--green); margin-bottom:6px;">Opportunity Signal</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Social proof and UGC content appears to be a white space in this brand's segment. No competitor is doing it consistently — potential differentiation angle.</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-4);">Research Data Sources</div>
      <div class="flex flex-col gap-3">
        <div class="flex items-center gap-3 panel">
          <div style="font-size:22px;">📸</div>
          <div>
            <div style="font-size:13px; font-weight:700;">Instagram</div>
            <div style="font-size:11.5px; color:var(--text-secondary); margin-top:2px;">Primary source · Last 30 days · 34 posts scanned</div>
          </div>
          <div style="margin-left:auto;"><span class="pill pill-done pill-no-dot">Connected</span></div>
        </div>
        <div class="flex items-center gap-3 panel">
          <div style="font-size:22px;">🌐</div>
          <div>
            <div style="font-size:13px; font-weight:700;">Website</div>
            <div style="font-size:11.5px; color:var(--text-secondary); margin-top:2px;">Products + pricing · 12 SKUs detected</div>
          </div>
          <div style="margin-left:auto;"><span class="pill pill-done pill-no-dot">Connected</span></div>
        </div>
        <div class="flex items-center gap-3 panel">
          <div style="font-size:22px;">📍</div>
          <div>
            <div style="font-size:13px; font-weight:700;">Google Business</div>
            <div style="font-size:11.5px; color:var(--text-secondary); margin-top:2px;">Reviews & sentiment · Limited access</div>
          </div>
          <div style="margin-left:auto;"><span class="pill pill-running pill-no-dot">Partial</span></div>
        </div>
        <div class="notice notice-info" style="margin-top:var(--sp-2);">
          <span class="notice-icon">🕐</span>
          All research is based on the <strong>last 30 days only</strong>. Older data is excluded to keep insights current and actionable.
        </div>
      </div>
    </div>

  </div>

</div>

<div class="flex justify-end">
  <a href="{{ route('discovery') }}" class="btn btn-primary btn-lg">Open Competitor Discovery →</a>
</div>

@endsection
