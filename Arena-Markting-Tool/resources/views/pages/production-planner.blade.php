@extends('layouts.app')
@section('title', 'Production Planner')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 13 of 16</span>
      <span class="page-eyebrow-phase">Execution Phase</span>
    </div>
    <h1 class="page-title">Production Planner</h1>
    <p class="page-subtitle">Manage the manual production workflow for ideas routed to the team. Assign people, set shoot and edit dates, track asset status, and mark items ready for posting when done.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">+ Add Production Task</button>
    <a href="{{ route('asset-upload') }}" class="btn btn-primary">Asset Upload & Review →</a>
  </div>
</div>

<div class="metrics-row">
  <div class="metric-card">
    <div class="metric-label">In Production</div>
    <div class="metric-value amber">1</div>
    <div class="metric-meta">Manual production tasks</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">AI in Progress</div>
    <div class="metric-value blue">2</div>
    <div class="metric-meta">Auto-generating content</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Next Shoot Date</div>
    <div class="metric-value">Apr 23</div>
    <div class="metric-meta">Wednesday · Studio booked</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Estimated Ready</div>
    <div class="metric-value green">Apr 26</div>
    <div class="metric-meta">All items ready by this date</div>
  </div>
</div>

{{-- Manual Production Task --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">🎬 Manual Production Tasks</div>
    <div class="card-subtitle">Ideas that require a real shoot, video edit, or human creative process before they can be published.</div>
  </div>

  <div class="production-card">
    <div class="production-card-header">
      <div style="display:flex; align-items:center; gap:var(--sp-4);">
        <div style="width:40px; height:40px; border-radius:var(--r-md); background:var(--amber-bg); border:1px solid rgba(255,201,92,.3); display:grid; place-items:center; font-size:18px; flex-shrink:0;">🎬</div>
        <div>
          <div style="font-size:14px; font-weight:800;">Reel — "3 ways to style the Ivory Linen Dress"</div>
          <div style="display:flex; gap:var(--sp-2); margin-top:var(--sp-2); flex-wrap:wrap;">
            <span class="tag tag-amber">In Production</span>
            <span class="tag">Reel · Instagram</span>
            <span class="tag">Ivory Linen Dress (primary)</span>
            <span class="tag">+ Soft White Shirt (support)</span>
          </div>
        </div>
      </div>
      <div style="display:flex; gap:var(--sp-3); align-items:center; flex-shrink:0; flex-wrap:wrap;">
        <button class="btn btn-sm btn-ghost">Edit</button>
        <span class="pill pill-running pill-no-dot">Shoot Pending</span>
      </div>
    </div>

    <div class="production-details">
      <div>
        <div class="prod-field-label">Production Type</div>
        <div class="prod-field-value">🎬 Video Reel (60–90 seconds)</div>
      </div>
      <div>
        <div class="prod-field-label">Shoot Date</div>
        <div class="prod-field-value date-val">Wednesday, Apr 23</div>
      </div>
      <div>
        <div class="prod-field-label">Editing Deadline</div>
        <div class="prod-field-value date-val">Friday, Apr 25</div>
      </div>
      <div>
        <div class="prod-field-label">Delivery / Ready</div>
        <div class="prod-field-value date-val">Saturday, Apr 26</div>
      </div>
      <div>
        <div class="prod-field-label">Location</div>
        <div class="prod-field-value">Studio + outdoor Zamalek</div>
      </div>
      <div>
        <div class="prod-field-label">Status</div>
        <div class="prod-field-value">📋 Brief confirmed · Shoot to start</div>
      </div>
    </div>

    {{-- Team Assignment --}}
    <div style="padding:var(--sp-5); border-top:1px solid var(--border);">
      <div class="section-label" style="margin-bottom:var(--sp-4);">Team Assignment</div>
      <div class="grid grid-3" style="gap:var(--sp-5);">
        <div>
          <div class="prod-field-label">Strategist</div>
          <div class="assignee-row" style="margin-top:var(--sp-2);">
            <div class="assignee-avatar" style="background:rgba(76,119,219,.2); color:var(--cyan);">M</div>
            <div style="font-size:13px; font-weight:600;">Mariam Hassan</div>
          </div>
        </div>
        <div>
          <div class="prod-field-label">Photographer / Director</div>
          <div class="assignee-row" style="margin-top:var(--sp-2);">
            <div class="assignee-avatar" style="background:rgba(93,232,176,.15); color:var(--green);">H</div>
            <div style="font-size:13px; font-weight:600;">Hany Adel</div>
          </div>
        </div>
        <div>
          <div class="prod-field-label">Video Editor</div>
          <div class="assignee-row" style="margin-top:var(--sp-2);">
            <div class="assignee-avatar" style="background:rgba(255,201,92,.15); color:var(--amber);">O</div>
            <div style="font-size:13px; font-weight:600;">Omar Khalil</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Required Assets --}}
    <div style="padding:0 var(--sp-5) var(--sp-5); border-top:1px solid var(--border);">
      <div class="section-label" style="margin-top:var(--sp-4); margin-bottom:var(--sp-3);">Required Assets</div>
      <div class="flex flex-col gap-2">
        <div class="flex items-center gap-3 panel" style="padding:var(--sp-2) var(--sp-3);">
          <span style="font-size:14px;">✅</span>
          <span style="font-size:12.5px;">Ivory Linen Summer Dress (physical product — confirmed available)</span>
        </div>
        <div class="flex items-center gap-3 panel" style="padding:var(--sp-2) var(--sp-3);">
          <span style="font-size:14px;">✅</span>
          <span style="font-size:12.5px;">Soft White Everyday Shirt (layering piece — confirmed available)</span>
        </div>
        <div class="flex items-center gap-3 panel" style="padding:var(--sp-2) var(--sp-3);">
          <span style="font-size:14px;">⏳</span>
          <span style="font-size:12.5px; color:var(--amber);">Accessories (sandals, bag) — team to source before shoot</span>
        </div>
        <div class="flex items-center gap-3 panel" style="padding:var(--sp-2) var(--sp-3);">
          <span style="font-size:14px;">⏳</span>
          <span style="font-size:12.5px; color:var(--amber);">Model booking — Mariam to confirm by Tuesday Apr 22</span>
        </div>
        <div class="flex items-center gap-3 panel" style="padding:var(--sp-2) var(--sp-3);">
          <span style="font-size:14px;">✅</span>
          <span style="font-size:12.5px;">Shoot brief document — approved and distributed</span>
        </div>
      </div>
    </div>

    {{-- Brief Notes --}}
    <div style="padding:0 var(--sp-5) var(--sp-5);">
      <div class="section-label" style="margin-bottom:var(--sp-3);">Shoot Brief Notes</div>
      <div class="panel" style="font-size:12.5px; color:var(--text-secondary); line-height:1.75;">
        <strong style="color:var(--text-primary);">Concept:</strong> Show the Ivory Linen Dress in 3 distinct styling scenarios — casual morning, office-ready, and evening out. Each transition should feel effortless. Keep cuts smooth. Music should be soft, upbeat, and Egyptian-market appropriate.<br><br>
        <strong style="color:var(--text-primary);">Shot requirements:</strong> Full-body + close-up of fabric detail per look. Outdoor Zamalek for casual look. Studio for office + evening looks. Natural lighting preferred.<br><br>
        <strong style="color:var(--text-primary);">Caption:</strong> Arena will generate 3 caption options after shoot is complete — team to select preferred version before posting.
      </div>
    </div>

    <div style="padding:0 var(--sp-5) var(--sp-5); display:flex; gap:var(--sp-3); justify-content:flex-end;">
      <button class="btn btn-ghost">Request Change</button>
      <a href="{{ route('asset-upload') }}" class="btn btn-primary">Upload Assets When Ready →</a>
    </div>
  </div>
</div>

{{-- AI in Progress --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">🤖 AI Generation in Progress</div>
    <div class="card-subtitle">These items are being generated by Arena automatically. No team action required until review.</div>
  </div>
  <div class="flex flex-col gap-4">
    <div class="step-item active">
      <div class="step-left">
        <div style="width:40px; height:40px; border-radius:var(--r-md); background:rgba(76,119,219,.12); border:1px solid var(--border-soft); display:grid; place-items:center; font-size:18px; flex-shrink:0;">🤖</div>
        <div>
          <div class="step-title">Static — Limited Summer Drop: Mocha Occasion Dress</div>
          <div class="step-desc">Arena is generating 3 post design variants + 2 caption options with price and urgency framing. ETA: ~4 minutes.</div>
          <div class="step-source-row" style="margin-top:var(--sp-2);">
            <span class="step-source">📸 Using existing product photography</span>
            <span class="step-source">Brand template applied</span>
          </div>
        </div>
      </div>
      <span class="pill pill-running">Generating</span>
    </div>

    <div class="step-item active">
      <div class="step-left">
        <div style="width:40px; height:40px; border-radius:var(--r-md); background:rgba(76,119,219,.12); border:1px solid var(--border-soft); display:grid; place-items:center; font-size:18px; flex-shrink:0;">🤖</div>
        <div>
          <div class="step-title">Story Set — Poll to Price Reveal Funnel</div>
          <div class="step-desc">Arena is generating 4 story frames: teaser, poll, reveal, CTA. Each with caption copy and timing suggestion. ETA: ~6 minutes.</div>
          <div class="step-source-row" style="margin-top:var(--sp-2);">
            <span class="step-source">📸 Sand Beige Wrap Set product image</span>
            <span class="step-source">Story template v2</span>
          </div>
        </div>
      </div>
      <span class="pill pill-running">Generating</span>
    </div>
  </div>
</div>

<div class="flex justify-end">
  <a href="{{ route('asset-upload') }}" class="btn btn-primary btn-lg">Asset Upload & Approval →</a>
</div>

@endsection
