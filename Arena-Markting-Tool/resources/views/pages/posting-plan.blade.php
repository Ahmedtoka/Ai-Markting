@extends('layouts.app')
@section('title', 'Posting Plan')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 15 of 16</span>
      <span class="page-eyebrow-phase">Execution Phase</span>
    </div>
    <h1 class="page-title">Posting Plan</h1>
    <p class="page-subtitle">Only approved, ready items appear here. Drag ideas onto calendar days to schedule them. Posts with all assets uploaded and approved are highlighted in green.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">Save Layout</button>
    <button class="btn btn-ghost">Export Calendar</button>
    <a href="{{ route('execution-board') }}" class="btn btn-primary">Open Execution Board →</a>
  </div>
</div>

<div class="metrics-row">
  <div class="metric-card">
    <div class="metric-label">Ready to Schedule</div>
    <div class="metric-value green">2</div>
    <div class="metric-meta">AI-approved items</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Pending Upload</div>
    <div class="metric-value amber">1</div>
    <div class="metric-meta">Manual production item</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Scheduled</div>
    <div class="metric-value blue">2</div>
    <div class="metric-meta">Posts on the calendar</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Week Starts</div>
    <div class="metric-value">Apr 21</div>
    <div class="metric-meta">Monday — Target week</div>
  </div>
</div>

<div class="grid grid-3-2" style="gap:var(--sp-6);">

  {{-- Approved Item Bank --}}
  <div>
    <div class="section-label" style="margin-bottom:var(--sp-3);">Approved & Ready Items</div>
    <div class="flex flex-col gap-3" style="margin-bottom:var(--sp-6);">

      {{-- Ready: Static --}}
      <div class="drag" style="padding:var(--sp-4); border-radius:var(--r-lg); border:1px solid rgba(93,232,176,.25); background:rgba(93,232,176,.06); cursor:grab;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:var(--sp-3);">
          <div>
            <div style="font-size:13.5px; font-weight:800; margin-bottom:var(--sp-2);">📸 Static — Limited Summer Drop</div>
            <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; margin-bottom:var(--sp-2);">
              <span class="tag tag-green">✓ Ready</span>
              <span class="tag">AI Generated</span>
              <span class="tag">Mocha Dress · 1,699 EGP</span>
            </div>
            <div style="font-size:12px; color:var(--text-secondary);">Feed post · Approved · All assets confirmed</div>
          </div>
          <span style="font-size:18px; color:var(--green);">✅</span>
        </div>
        <div style="margin-top:var(--sp-3); padding-top:var(--sp-3); border-top:1px solid rgba(93,232,176,.15); font-size:11px; color:var(--text-muted);">Drag to calendar day below ↓</div>
      </div>

      {{-- Ready: Story Set --}}
      <div class="drag" style="padding:var(--sp-4); border-radius:var(--r-lg); border:1px solid rgba(93,232,176,.25); background:rgba(93,232,176,.06); cursor:grab;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:var(--sp-3);">
          <div>
            <div style="font-size:13.5px; font-weight:800; margin-bottom:var(--sp-2);">📖 Story Set — Poll Funnel</div>
            <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; margin-bottom:var(--sp-2);">
              <span class="tag tag-green">✓ Ready</span>
              <span class="tag">AI Generated</span>
              <span class="tag">4 frames · Sand Beige Set</span>
            </div>
            <div style="font-size:12px; color:var(--text-secondary);">Instagram Stories · Approved · 4 frames ready</div>
          </div>
          <span style="font-size:18px; color:var(--green);">✅</span>
        </div>
        <div style="margin-top:var(--sp-3); padding-top:var(--sp-3); border-top:1px solid rgba(93,232,176,.15); font-size:11px; color:var(--text-muted);">Drag to calendar day below ↓</div>
      </div>

      {{-- Not ready: Reel --}}
      <div style="padding:var(--sp-4); border-radius:var(--r-lg); border:1px dashed rgba(255,201,92,.3); background:rgba(255,201,92,.04); opacity:.7;">
        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:var(--sp-3);">
          <div>
            <div style="font-size:13.5px; font-weight:800; margin-bottom:var(--sp-2);">🎬 Reel — 3 Ways to Style</div>
            <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap; margin-bottom:var(--sp-2);">
              <span class="pill pill-running pill-no-dot">In Production</span>
              <span class="tag">Manual · Ivory Linen Dress</span>
            </div>
            <div style="font-size:12px; color:var(--amber);">⏳ Waiting for asset upload — shoot Apr 23</div>
          </div>
          <span style="font-size:18px; color:var(--amber);">⏳</span>
        </div>
        <div style="margin-top:var(--sp-3); padding-top:var(--sp-3); border-top:1px solid rgba(255,201,92,.15); font-size:11px; color:var(--amber);">Will become available after production upload on Apr 26</div>
      </div>
    </div>

    {{-- Suggested Timing --}}
    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-4);">💡 Arena Timing Suggestions</div>
      <div class="flex flex-col gap-3">
        <div class="panel">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--cyan); margin-bottom:var(--sp-2);">Best Days This Week</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Tuesday and Wednesday are the highest engagement days for fashion in Egypt. Monday works well for Stories.</div>
        </div>
        <div class="panel">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--amber); margin-bottom:var(--sp-2);">Best Time Slots</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Feed posts: 8–9pm · Stories: 10am or 9pm · Based on Egyptian Instagram user activity patterns.</div>
        </div>
        <div class="panel">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--green); margin-bottom:var(--sp-2);">Competitor Publishing Pattern</div>
          <div style="font-size:12.5px; color:var(--text-secondary); line-height:1.65;">Luna Edit publishes Mon + Wed + Fri. Avoid direct same-day overlap — or compete head-to-head on Wednesdays if you want direct visibility.</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Weekly Calendar --}}
  <div>
    <div class="section-label" style="margin-bottom:var(--sp-3);">Week of April 21–27, 2025</div>
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:var(--sp-3);">

      <div class="posting-day">
        <div class="posting-day-header">Mon Apr 21</div>
        <div class="post-slot stories">
          <div class="post-slot-type">Stories</div>
          <strong style="font-size:11.5px;">Poll → Price Reveal</strong>
          <div class="post-slot-time">10:00 AM</div>
        </div>
      </div>

      <div class="posting-day today">
        <div class="posting-day-header">Tue Apr 22 · Today</div>
        <div class="empty-state" style="padding:var(--sp-5);">
          <div style="font-size:24px; margin-bottom:var(--sp-2);">+</div>
          <div style="font-size:11px; color:var(--text-muted);">Drop item here</div>
        </div>
      </div>

      <div class="posting-day">
        <div class="posting-day-header">Wed Apr 23</div>
        <div class="post-slot static">
          <div class="post-slot-type">Static · Feed</div>
          <strong style="font-size:11.5px;">Limited Summer Drop</strong>
          <div class="post-slot-time">8:30 PM</div>
        </div>
      </div>

      <div class="posting-day">
        <div class="posting-day-header">Thu Apr 24</div>
        <div class="empty-state" style="padding:var(--sp-5);">
          <div style="font-size:24px; margin-bottom:var(--sp-2);">+</div>
          <div style="font-size:11px; color:var(--text-muted);">Drop item here</div>
        </div>
      </div>

      <div class="posting-day">
        <div class="posting-day-header">Fri Apr 25</div>
        <div class="empty-state" style="padding:var(--sp-5);">
          <div style="font-size:24px; margin-bottom:var(--sp-2);">+</div>
          <div style="font-size:11px; color:var(--text-muted);">Drop item here</div>
        </div>
      </div>

      <div class="posting-day">
        <div class="posting-day-header">Sat Apr 26</div>
        <div class="post-slot reel" style="opacity:.55;">
          <div class="post-slot-type">Reel ⏳ Pending</div>
          <strong style="font-size:11.5px;">3 Ways to Style</strong>
          <div class="post-slot-time">TBD — after upload</div>
        </div>
      </div>

      <div class="posting-day" style="grid-column:span 2;">
        <div class="posting-day-header">Sun Apr 27</div>
        <div class="empty-state" style="padding:var(--sp-5);">
          <div style="font-size:24px; margin-bottom:var(--sp-2);">+</div>
          <div style="font-size:11px; color:var(--text-muted);">Rest day or additional post</div>
        </div>
      </div>

    </div>

    {{-- Week Summary --}}
    <div class="panel" style="margin-top:var(--sp-4);">
      <div class="section-label" style="margin-bottom:var(--sp-3);">Week Summary</div>
      <div class="grid grid-3" style="gap:var(--sp-3);">
        <div style="text-align:center;">
          <div style="font-size:22px; font-weight:900; color:var(--green);">2</div>
          <div style="font-size:11px; color:var(--text-muted);">Posts scheduled</div>
        </div>
        <div style="text-align:center;">
          <div style="font-size:22px; font-weight:900; color:var(--cyan);">Tue · Wed</div>
          <div style="font-size:11px; color:var(--text-muted);">Best posting days</div>
        </div>
        <div style="text-align:center;">
          <div style="font-size:22px; font-weight:900; color:var(--amber);">+1 pending</div>
          <div style="font-size:11px; color:var(--text-muted);">Reel after Apr 26</div>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="flex justify-end">
  <a href="{{ route('execution-board') }}" class="btn btn-primary btn-lg">Open Execution Board →</a>
</div>

@endsection
