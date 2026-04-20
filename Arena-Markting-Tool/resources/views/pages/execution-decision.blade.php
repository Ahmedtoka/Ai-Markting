@extends('layouts.app')
@section('title', 'Execution Decision')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 12 of 16</span>
      <span class="page-eyebrow-phase">Execution Phase</span>
    </div>
    <h1 class="page-title">Execution Decision</h1>
    <p class="page-subtitle">For each selected idea, your team decides: let Arena generate the content with AI, or produce it manually with a shoot, edit, and review process. This decision determines the next steps in the workflow.</p>
  </div>
  <div class="page-actions">
    <span class="pill pill-info pill-no-dot">3 Ideas to Decide</span>
    <a href="{{ route('production-planner') }}" class="btn btn-primary">Confirm & Continue →</a>
  </div>
</div>

<div class="notice notice-info">
  <span class="notice-icon">🔀</span>
  <div>
    <strong>AI Generated</strong> ideas move directly to the Posting Plan once content is produced. &nbsp;|&nbsp;
    <strong>Manual Production</strong> ideas go through the Production Planner first — assign people, schedule the shoot, upload assets — then join the Posting Plan once ready.
  </div>
</div>

<div class="flex flex-col gap-5">

  {{-- Idea 1: Reel --}}
  <div class="decision-card">
    <div class="decision-card-header">
      <div style="display:flex; align-items:center; gap:var(--sp-4);">
        <div style="width:44px; height:44px; border-radius:50%; background:var(--green-bg); border:2px solid var(--green); display:grid; place-items:center; font-size:18px; font-weight:900; color:var(--green); flex-shrink:0;">1</div>
        <div>
          <div style="font-size:15px; font-weight:800;">🎬 Reel — "3 ways to style the Ivory Linen Dress"</div>
          <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
            <span class="tag tag-green">Ranking: #1 · Highest Priority</span>
            <span class="tag">Ivory Linen Dress (primary)</span>
            <span class="tag">Effort: Medium</span>
          </div>
        </div>
      </div>
      <div style="display:flex; gap:var(--sp-3); flex-shrink:0; align-items:center;">
        <span style="font-size:11.5px; color:var(--text-muted);">Due estimate: 7 days</span>
      </div>
    </div>

    <div style="font-size:13px; color:var(--text-secondary); line-height:1.7; margin-bottom:var(--sp-5);">
      A styling reel requires live model footage — this cannot be fully AI-generated at current quality. Manual production is the right choice here. The shoot will also produce static and story assets as a byproduct.
    </div>

    <div class="decision-type-row">
      <div class="decision-option" data-type="ai">
        <div class="decision-option-icon">🤖</div>
        <div class="decision-option-label">AI Generated</div>
        <div class="decision-option-sub">Arena produces the content automatically using brand assets and approved templates.</div>
        <div style="margin-top:var(--sp-3); font-size:11px; color:var(--text-muted); border-top:1px solid var(--border); padding-top:var(--sp-2);">Best for: static posts, carousel designs, story templates, captions</div>
      </div>
      <div class="decision-option manual-selected" data-type="manual">
        <div class="decision-option-icon">🎬</div>
        <div class="decision-option-label">Manual Production</div>
        <div class="decision-option-sub">Team schedules a shoot, produces the content, uploads assets, then marks it ready for posting.</div>
        <div style="margin-top:var(--sp-3); font-size:11px; color:var(--amber); border-top:1px solid rgba(255,201,92,.2); padding-top:var(--sp-2);">→ Will route to Production Planner</div>
      </div>
    </div>
    <div class="decision-notice" style="display:block; margin-top:var(--sp-4); padding:var(--sp-3) var(--sp-4); background:rgba(255,201,92,.06); border:1px solid rgba(255,201,92,.2); border-radius:var(--r-md); font-size:12.5px; color:var(--amber);">
      → This idea will be routed to the Production Planner for manual shoot and editing.
    </div>
  </div>

  {{-- Idea 2: Static --}}
  <div class="decision-card">
    <div class="decision-card-header">
      <div style="display:flex; align-items:center; gap:var(--sp-4);">
        <div style="width:44px; height:44px; border-radius:50%; background:var(--amber-bg); border:2px solid var(--amber); display:grid; place-items:center; font-size:18px; font-weight:900; color:var(--amber); flex-shrink:0;">2</div>
        <div>
          <div style="font-size:15px; font-weight:800;">📸 Static — Limited Summer Drop: Mocha Occasion Dress</div>
          <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
            <span class="tag tag-amber">Ranking: #2 · High Priority</span>
            <span class="tag">Mocha Occasion Dress (primary)</span>
            <span class="tag tag-green">Effort: Low — Existing assets</span>
          </div>
        </div>
      </div>
      <div style="display:flex; gap:var(--sp-3); flex-shrink:0; align-items:center;">
        <span style="font-size:11.5px; color:var(--text-muted);">Due estimate: 2 days</span>
      </div>
    </div>

    <div style="font-size:13px; color:var(--text-secondary); line-height:1.7; margin-bottom:var(--sp-5);">
      This is a static sales post — existing product photography is sufficient. Arena can generate the designed post layout and caption with the price and urgency framing. No new shoot needed. AI is the right choice here.
    </div>

    <div class="decision-type-row">
      <div class="decision-option ai-selected" data-type="ai">
        <div class="decision-option-icon">🤖</div>
        <div class="decision-option-label">AI Generated</div>
        <div class="decision-option-sub">Arena produces the content automatically using brand assets and approved templates.</div>
        <div style="margin-top:var(--sp-3); font-size:11px; color:var(--blue-bright); border-top:1px solid var(--border-accent); padding-top:var(--sp-2);">→ Will move directly to Posting Plan</div>
      </div>
      <div class="decision-option" data-type="manual">
        <div class="decision-option-icon">🎬</div>
        <div class="decision-option-label">Manual Production</div>
        <div class="decision-option-sub">Team schedules a shoot, produces the content, uploads assets, then marks it ready for posting.</div>
        <div style="margin-top:var(--sp-3); font-size:11px; color:var(--text-muted); border-top:1px solid var(--border); padding-top:var(--sp-2);">Best for: reels, model shots, campaign photography</div>
      </div>
    </div>
    <div class="decision-notice" style="display:block; margin-top:var(--sp-4); padding:var(--sp-3) var(--sp-4); background:rgba(76,119,219,.07); border:1px solid var(--border-accent); border-radius:var(--r-md); font-size:12.5px; color:var(--cyan);">
      → This idea will move directly to the Posting Plan once content is generated.
    </div>
  </div>

  {{-- Idea 3: Stories --}}
  <div class="decision-card">
    <div class="decision-card-header">
      <div style="display:flex; align-items:center; gap:var(--sp-4);">
        <div style="width:44px; height:44px; border-radius:50%; background:var(--bg-active); border:2px solid var(--blue-bright); display:grid; place-items:center; font-size:18px; font-weight:900; color:var(--cyan); flex-shrink:0;">3</div>
        <div>
          <div style="font-size:15px; font-weight:800;">📖 Story Set — Poll to Price Reveal Funnel</div>
          <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
            <span class="tag">Ranking: #3 · Standard</span>
            <span class="tag">Sand Beige Wrap Set (primary)</span>
            <span class="tag tag-green">Effort: Low</span>
          </div>
        </div>
      </div>
      <div style="display:flex; gap:var(--sp-3); flex-shrink:0; align-items:center;">
        <span style="font-size:11.5px; color:var(--text-muted);">Due estimate: 1 day</span>
      </div>
    </div>

    <div style="font-size:13px; color:var(--text-secondary); line-height:1.7; margin-bottom:var(--sp-5);">
      Story templates, poll stickers, copy, and pricing overlays can all be generated by Arena using brand templates. The product image is already available. AI generation is fast and appropriate for this format.
    </div>

    <div class="decision-type-row">
      <div class="decision-option ai-selected" data-type="ai">
        <div class="decision-option-icon">🤖</div>
        <div class="decision-option-label">AI Generated</div>
        <div class="decision-option-sub">Arena produces the content automatically using brand assets and approved templates.</div>
        <div style="margin-top:var(--sp-3); font-size:11px; color:var(--blue-bright); border-top:1px solid var(--border-accent); padding-top:var(--sp-2);">→ Will move directly to Posting Plan</div>
      </div>
      <div class="decision-option" data-type="manual">
        <div class="decision-option-icon">🎬</div>
        <div class="decision-option-label">Manual Production</div>
        <div class="decision-option-sub">Team schedules a shoot, produces the content, uploads assets, then marks it ready for posting.</div>
        <div style="margin-top:var(--sp-3); font-size:11px; color:var(--text-muted); border-top:1px solid var(--border); padding-top:var(--sp-2);">Best for: reels, model shots, campaign photography</div>
      </div>
    </div>
    <div class="decision-notice" style="display:block; margin-top:var(--sp-4); padding:var(--sp-3) var(--sp-4); background:rgba(76,119,219,.07); border:1px solid var(--border-accent); border-radius:var(--r-md); font-size:12.5px; color:var(--cyan);">
      → This idea will move directly to the Posting Plan once content is generated.
    </div>
  </div>

</div>

{{-- Summary --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Decision Summary</div>
  </div>
  <div class="grid grid-2" style="gap:var(--sp-5);">
    <div>
      <div class="section-label" style="color:var(--amber); margin-bottom:var(--sp-3);">Manual Production (1 idea)</div>
      <div class="panel" style="border-color:rgba(255,201,92,.2);">
        <div style="font-size:13px; font-weight:700;">🎬 Reel — 3 ways to style the Ivory Linen Dress</div>
        <div style="font-size:12px; color:var(--text-secondary); margin-top:4px;">→ Routing to Production Planner</div>
      </div>
    </div>
    <div>
      <div class="section-label" style="color:var(--cyan); margin-bottom:var(--sp-3);">AI Generated (2 ideas)</div>
      <div class="flex flex-col gap-3">
        <div class="panel" style="border-color:rgba(76,119,219,.2);">
          <div style="font-size:13px; font-weight:700;">📸 Static — Limited Summer Drop</div>
          <div style="font-size:12px; color:var(--text-secondary); margin-top:4px;">→ Routing directly to Posting Plan</div>
        </div>
        <div class="panel" style="border-color:rgba(76,119,219,.2);">
          <div style="font-size:13px; font-weight:700;">📖 Story Set — Poll Funnel</div>
          <div style="font-size:12px; color:var(--text-secondary); margin-top:4px;">→ Routing directly to Posting Plan</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="flex justify-end">
  <a href="{{ route('production-planner') }}" class="btn btn-primary btn-lg">Go to Production Planner →</a>
</div>

@endsection
