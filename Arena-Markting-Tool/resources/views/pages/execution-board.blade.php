@extends('layouts.app')
@section('title', 'Execution Board')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 16 of 16</span>
      <span class="page-eyebrow-phase">Execution Phase</span>
    </div>
    <h1 class="page-title">Execution Board</h1>
    <p class="page-subtitle">A live Kanban view of everything in the current content cycle. See who owns what, what's blocked, what's delayed, and what's already live. Drag cards between columns to update status.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">+ Add Task</button>
    <button class="btn btn-ghost">Filter by Assignee</button>
    <button class="btn btn-ghost">Export Board</button>
    <a href="{{ route('brand-input') }}" class="btn btn-primary">Start New Cycle →</a>
  </div>
</div>

{{-- Board Overview --}}
<div class="metrics-row">
  <div class="metric-card">
    <div class="metric-label">Total Tasks</div>
    <div class="metric-value blue">8</div>
    <div class="metric-meta">Across all columns</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">In Production</div>
    <div class="metric-value amber">2</div>
    <div class="metric-meta">1 blocked · 1 on track</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Ready to Post</div>
    <div class="metric-value green">2</div>
    <div class="metric-meta">Approved · Awaiting schedule</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Live / Scheduled</div>
    <div class="metric-value">1</div>
    <div class="metric-meta">Scheduled for Wed 8:30pm</div>
  </div>
</div>

{{-- Team Overview Strip --}}
<div class="card" style="padding:var(--sp-4) var(--sp-5);">
  <div style="display:flex; align-items:center; gap:var(--sp-6); flex-wrap:wrap;">
    <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--text-muted);">Team This Week</div>
    <div class="flex gap-4 flex-wrap" style="flex:1;">
      <div class="flex items-center gap-2">
        <div class="kanban-avatar" style="background:rgba(76,119,219,.25); color:var(--cyan); width:32px; height:32px; font-size:13px;">M</div>
        <div>
          <div style="font-size:12.5px; font-weight:700;">Mariam</div>
          <div style="font-size:10.5px; color:var(--text-secondary);">Strategist · 3 tasks</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div class="kanban-avatar" style="background:rgba(93,232,176,.2); color:var(--green); width:32px; height:32px; font-size:13px;">H</div>
        <div>
          <div style="font-size:12.5px; font-weight:700;">Hany</div>
          <div style="font-size:10.5px; color:var(--text-secondary);">Photography · 2 tasks</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div class="kanban-avatar" style="background:rgba(255,201,92,.2); color:var(--amber); width:32px; height:32px; font-size:13px;">O</div>
        <div>
          <div style="font-size:12.5px; font-weight:700;">Omar</div>
          <div style="font-size:10.5px; color:var(--text-secondary);">Video · 2 tasks</div>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <div class="kanban-avatar" style="background:rgba(185,125,255,.2); color:var(--purple); width:32px; height:32px; font-size:13px;">N</div>
        <div>
          <div style="font-size:12.5px; font-weight:700;">Nour</div>
          <div style="font-size:10.5px; color:var(--text-secondary);">Design · 1 task</div>
        </div>
      </div>
    </div>
    <div style="display:flex; gap:var(--sp-3);">
      <div class="flex items-center gap-2"><div style="width:8px;height:8px;border-radius:50%;background:var(--red);"></div><div style="font-size:11.5px;">1 blocked</div></div>
      <div class="flex items-center gap-2"><div style="width:8px;height:8px;border-radius:50%;background:var(--amber);"></div><div style="font-size:11.5px;">2 at risk</div></div>
      <div class="flex items-center gap-2"><div style="width:8px;height:8px;border-radius:50%;background:var(--green);"></div><div style="font-size:11.5px;">5 on track</div></div>
    </div>
  </div>
</div>

{{-- Kanban Board --}}
<div class="kanban-board">

  {{-- Column 1: Brief --}}
  <div class="kanban-col brief">
    <div class="kanban-col-header">
      <div class="kanban-col-title">
        <div class="kanban-col-dot"></div>
        Brief
      </div>
      <div class="kanban-col-count">2</div>
    </div>
    <div class="kanban-col-body">

      <div class="kanban-card">
        <div class="kanban-card-tags">
          <span class="tag">Stories</span>
          <span class="tag">Reel B</span>
        </div>
        <div class="kanban-card-title">Occasion reel — Evening look Mocha Dress</div>
        <div class="kanban-card-sub">Brief drafted. Team to review before shoot brief is locked. Linked to upcoming campaign series.</div>
        <div class="kanban-card-footer">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(76,119,219,.25); color:var(--cyan);">M</div>
            <div class="kanban-assignee-name">Mariam</div>
          </div>
          <div class="kanban-due">Due Apr 28</div>
        </div>
      </div>

      <div class="kanban-card">
        <div class="kanban-card-tags">
          <span class="tag">Carousel</span>
        </div>
        <div class="kanban-card-title">Summer outfit guide — 5 looks carousel</div>
        <div class="kanban-card-sub">Idea approved in ranking. Brief not started. Nour to begin layout once styling reel is done.</div>
        <div class="kanban-card-footer">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(185,125,255,.2); color:var(--purple);">N</div>
            <div class="kanban-assignee-name">Nour</div>
          </div>
          <div class="kanban-due">Due May 2</div>
        </div>
      </div>

    </div>
  </div>

  {{-- Column 2: Production --}}
  <div class="kanban-col production">
    <div class="kanban-col-header">
      <div class="kanban-col-title">
        <div class="kanban-col-dot"></div>
        In Production
      </div>
      <div class="kanban-col-count">2</div>
    </div>
    <div class="kanban-col-body">

      {{-- Blocked card --}}
      <div class="kanban-card" style="border-color:rgba(255,112,135,.2);">
        <div class="kanban-card-tags">
          <span class="tag tag-red">🚨 Blocked</span>
          <span class="tag">Reel</span>
        </div>
        <div class="kanban-card-title">Reel — 3 Ways to Style Ivory Linen Dress</div>
        <div class="kanban-card-sub">Shoot is Apr 23. Shoot brief confirmed. Video team assigned.</div>
        <div class="kanban-blocker">🚨 Blocker: Model booking not confirmed. Mariam to resolve by Apr 22 EOD.</div>
        <div class="kanban-card-footer" style="margin-top:var(--sp-3);">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(255,201,92,.2); color:var(--amber);">O</div>
            <div class="kanban-assignee-name">Omar (Editor)</div>
          </div>
          <div class="kanban-due overdue">Shoot Apr 23</div>
        </div>
      </div>

      <div class="kanban-card">
        <div class="kanban-card-tags">
          <span class="tag tag-green">🤖 AI</span>
          <span class="tag">Generating</span>
        </div>
        <div class="kanban-card-title">AI Content — Static + Story Set</div>
        <div class="kanban-card-sub">Arena is generating 3 post designs + 4 story frames. Estimated completion: ~10 minutes.</div>
        <div class="kanban-card-footer">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(76,119,219,.25); color:var(--cyan);">🤖</div>
            <div class="kanban-assignee-name">Arena AI</div>
          </div>
          <div class="kanban-due today">Due: Today</div>
        </div>
      </div>

    </div>
  </div>

  {{-- Column 3: Review --}}
  <div class="kanban-col review">
    <div class="kanban-col-header">
      <div class="kanban-col-title">
        <div class="kanban-col-dot"></div>
        In Review
      </div>
      <div class="kanban-col-count">1</div>
    </div>
    <div class="kanban-col-body">

      <div class="kanban-card" style="border-color:rgba(185,125,255,.2);">
        <div class="kanban-card-tags">
          <span class="tag tag-purple">Review</span>
          <span class="tag">Static</span>
        </div>
        <div class="kanban-card-title">Caption review — Mocha Dress drop post</div>
        <div class="kanban-card-sub">Two caption options generated by Arena. Mariam to select preferred version by end of day.</div>
        <div class="kanban-card-footer">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(76,119,219,.25); color:var(--cyan);">M</div>
            <div class="kanban-assignee-name">Mariam</div>
          </div>
          <div class="kanban-due today">Due: Today</div>
        </div>
      </div>

    </div>
  </div>

  {{-- Column 4: Ready --}}
  <div class="kanban-col ready">
    <div class="kanban-col-header">
      <div class="kanban-col-title">
        <div class="kanban-col-dot"></div>
        Ready to Post
      </div>
      <div class="kanban-col-count">2</div>
    </div>
    <div class="kanban-col-body">

      <div class="kanban-card" style="border-color:rgba(93,232,176,.2);">
        <div class="kanban-card-tags">
          <span class="tag tag-green">✓ Approved</span>
          <span class="tag">Stories</span>
        </div>
        <div class="kanban-card-title">Story Set — Poll to Price Reveal Funnel</div>
        <div class="kanban-card-sub">4 frames approved. Scheduled Monday Apr 21, 10am. Sand Beige Wrap Set.</div>
        <div class="kanban-card-footer">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(185,125,255,.2); color:var(--purple);">N</div>
            <div class="kanban-assignee-name">Nour</div>
          </div>
          <div class="kanban-due">Apr 21 · 10am</div>
        </div>
      </div>

      <div class="kanban-card" style="border-color:rgba(93,232,176,.2);">
        <div class="kanban-card-tags">
          <span class="tag tag-green">✓ Approved</span>
          <span class="tag">Static</span>
        </div>
        <div class="kanban-card-title">Static — Limited Summer Drop: Mocha Dress</div>
        <div class="kanban-card-sub">Variant A + Caption A approved. Scheduled Wed Apr 23, 8:30pm.</div>
        <div class="kanban-card-footer">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(76,119,219,.25); color:var(--cyan);">M</div>
            <div class="kanban-assignee-name">Mariam</div>
          </div>
          <div class="kanban-due">Apr 23 · 8:30pm</div>
        </div>
      </div>

    </div>
  </div>

  {{-- Column 5: Scheduled / Live --}}
  <div class="kanban-col scheduled">
    <div class="kanban-col-header">
      <div class="kanban-col-title">
        <div class="kanban-col-dot"></div>
        Scheduled · Live
      </div>
      <div class="kanban-col-count">1</div>
    </div>
    <div class="kanban-col-body">

      <div class="kanban-card" style="border-color:rgba(126,200,255,.2);">
        <div class="kanban-card-tags">
          <span class="tag" style="background:rgba(126,200,255,.12); color:var(--cyan); border-color:rgba(126,200,255,.2);">📡 Scheduled</span>
          <span class="tag">Stories</span>
        </div>
        <div class="kanban-card-title">Story Set — Poll Funnel (previous run)</div>
        <div class="kanban-card-sub">Published Mon Apr 14. Generated strong DM volume (12 DMs within 2h). Story reach: 4.2K.</div>
        <div class="kanban-card-footer">
          <div class="kanban-assignee">
            <div class="kanban-avatar" style="background:rgba(76,119,219,.25); color:var(--cyan);">M</div>
            <div class="kanban-assignee-name">Mariam</div>
          </div>
          <div class="kanban-due" style="color:var(--green);">Live · Apr 14</div>
        </div>
      </div>

    </div>
  </div>

</div>

{{-- Activity Log --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Recent Activity</div>
    <span class="pill pill-done pill-no-dot">Auto-updating</span>
  </div>
  <div class="flex flex-col gap-2">
    <div class="flex items-center gap-3 panel" style="padding:var(--sp-3);">
      <div style="font-size:15px;">✅</div>
      <div style="flex:1; font-size:12.5px;"><strong>Mariam</strong> approved Caption A for the Mocha Dress static post.</div>
      <div style="font-size:11px; color:var(--text-muted);">2 min ago</div>
    </div>
    <div class="flex items-center gap-3 panel" style="padding:var(--sp-3);">
      <div style="font-size:15px;">🤖</div>
      <div style="flex:1; font-size:12.5px;"><strong>Arena AI</strong> completed Story Set generation — 4 frames ready for review.</div>
      <div style="font-size:11px; color:var(--text-muted);">8 min ago</div>
    </div>
    <div class="flex items-center gap-3 panel" style="padding:var(--sp-3);">
      <div style="font-size:15px;">🚨</div>
      <div style="flex:1; font-size:12.5px;"><strong>Omar</strong> flagged a blocker on the Ivory Dress reel — model booking not confirmed.</div>
      <div style="font-size:11px; color:var(--text-muted);">1 hr ago</div>
    </div>
    <div class="flex items-center gap-3 panel" style="padding:var(--sp-3);">
      <div style="font-size:15px;">📅</div>
      <div style="flex:1; font-size:12.5px;"><strong>Hany</strong> confirmed studio booking for Apr 23 shoot — Zamalek location + studio confirmed.</div>
      <div style="font-size:11px; color:var(--text-muted);">3 hrs ago</div>
    </div>
    <div class="flex items-center gap-3 panel" style="padding:var(--sp-3);">
      <div style="font-size:15px;">🚀</div>
      <div style="flex:1; font-size:12.5px;"><strong>System</strong> moved 2 ideas from Ideas Ranking to Execution Decision — Mariam to review.</div>
      <div style="font-size:11px; color:var(--text-muted);">Yesterday</div>
    </div>
  </div>
</div>

<div class="notice notice-green">
  <span class="notice-icon">🎉</span>
  <div>
    <strong>Research-to-execution cycle complete.</strong> Arena has taken Noir Atelier from brand input through competitor analysis, gap mapping, idea generation, ranking, production planning, and execution tracking — all based on the last 30 days of real market data.
    <br><div style="margin-top:var(--sp-2);"><a href="{{ route('brand-input') }}" style="color:var(--green); font-weight:700;">← Start a new cycle with updated data</a></div>
  </div>
</div>

@endsection
