<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Arena Brand Copilot') — Arena</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/arena.css') }}">
  @stack('head')
</head>
<body>

<div class="app">

  {{-- ============================================================
       SIDEBAR
       ============================================================ --}}
  <aside class="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
      <div class="sidebar-brand-icon">🏟️</div>
      <div class="sidebar-brand-text">
        <h1>Arena Brand Copilot</h1>
        <p>AI marketing OS for your team</p>
      </div>
    </div>

    {{-- Research Phase --}}
    <div class="nav-group">
      <div class="nav-group-label">Research Phase</div>

      <a href="{{ route('brand-input') }}" class="nav-item {{ request()->routeIs('brand-input') ? 'active' : '' }}">
        <div class="nav-num">1</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Brand Input</div>
          <div class="nav-item-sub">Guided onboarding wizard</div>
        </div>
        @if(!request()->routeIs('brand-input')) <div class="nav-done-dot"></div> @endif
      </a>

      <a href="{{ route('snapshot') }}" class="nav-item {{ request()->routeIs('snapshot') ? 'active' : '' }}">
        <div class="nav-num">2</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Brand Snapshot</div>
          <div class="nav-item-sub">Structured brand understanding</div>
        </div>
      </a>

      <a href="{{ route('pipeline') }}" class="nav-item {{ request()->routeIs('pipeline') ? 'active' : '' }}">
        <div class="nav-num">3</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Research Pipeline</div>
          <div class="nav-item-sub">Live AI workflow stages</div>
        </div>
      </a>

      <a href="{{ route('discovery') }}" class="nav-item {{ request()->routeIs('discovery') ? 'active' : '' }}">
        <div class="nav-num">4</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Competitor Discovery</div>
          <div class="nav-item-sub">Suggested market set</div>
        </div>
      </a>

      <a href="{{ route('deep-dive') }}" class="nav-item {{ request()->routeIs('deep-dive') ? 'active' : '' }}">
        <div class="nav-num">5</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Competitor Deep Dive</div>
          <div class="nav-item-sub">Strategy & content patterns</div>
        </div>
      </a>

      <a href="{{ route('analysis') }}" class="nav-item {{ request()->routeIs('analysis') ? 'active' : '' }}">
        <div class="nav-num">6</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Market Intelligence</div>
          <div class="nav-item-sub">Cross-brand analysis</div>
        </div>
      </a>

      <a href="{{ route('gaps') }}" class="nav-item {{ request()->routeIs('gaps') ? 'active' : '' }}">
        <div class="nav-num">7</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Gap Map & Evidence</div>
          <div class="nav-item-sub">Where the brand is losing</div>
        </div>
      </a>
    </div>

    {{-- Strategy Phase --}}
    <div class="nav-group">
      <div class="nav-group-label">Strategy Phase</div>

      <a href="{{ route('summary') }}" class="nav-item {{ request()->routeIs('summary') ? 'active' : '' }}">
        <div class="nav-num">8</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Strategic Summary</div>
          <div class="nav-item-sub">Research close & direction</div>
        </div>
      </a>

      <a href="{{ route('product-base') }}" class="nav-item {{ request()->routeIs('product-base') ? 'active' : '' }}">
        <div class="nav-num">9</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Product Base</div>
          <div class="nav-item-sub">Products feeding ideas</div>
        </div>
      </a>

      <a href="{{ route('ideas') }}" class="nav-item {{ request()->routeIs('ideas') ? 'active' : '' }}">
        <div class="nav-num">10</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Ideas Engine</div>
          <div class="nav-item-sub">Multi-product content ideas</div>
        </div>
      </a>

      <a href="{{ route('ranking') }}" class="nav-item {{ request()->routeIs('ranking') ? 'active' : '' }}">
        <div class="nav-num">11</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Ideas Ranking</div>
          <div class="nav-item-sub">Explained priority logic</div>
        </div>
      </a>
    </div>

    {{-- Execution Phase --}}
    <div class="nav-group">
      <div class="nav-group-label">Execution Phase</div>

      <a href="{{ route('execution-decision') }}" class="nav-item {{ request()->routeIs('execution-decision') ? 'active' : '' }}">
        <div class="nav-num">12</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Execution Decision</div>
          <div class="nav-item-sub">AI or manual production</div>
        </div>
      </a>

      <a href="{{ route('production-planner') }}" class="nav-item {{ request()->routeIs('production-planner') ? 'active' : '' }}">
        <div class="nav-num">13</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Production Planner</div>
          <div class="nav-item-sub">Shoot dates, assets, roles</div>
        </div>
      </a>

      <a href="{{ route('asset-upload') }}" class="nav-item {{ request()->routeIs('asset-upload') ? 'active' : '' }}">
        <div class="nav-num">14</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Asset Upload</div>
          <div class="nav-item-sub">Ready for posting approval</div>
        </div>
      </a>

      <a href="{{ route('posting-plan') }}" class="nav-item {{ request()->routeIs('posting-plan') ? 'active' : '' }}">
        <div class="nav-num">15</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Posting Plan</div>
          <div class="nav-item-sub">Calendar of ready items</div>
        </div>
      </a>

      <a href="{{ route('execution-board') }}" class="nav-item {{ request()->routeIs('execution-board') ? 'active' : '' }}">
        <div class="nav-num">16</div>
        <div class="nav-item-content">
          <div class="nav-item-title">Execution Board</div>
          <div class="nav-item-sub">Kanban task board</div>
        </div>
      </a>
    </div>

    {{-- Workspace --}}
    <div class="sidebar-workspace">
      <div class="sidebar-workspace-label">Active Workspace</div>
      <div class="sidebar-workspace-name">Noir Atelier</div>
      <div class="sidebar-workspace-meta">
        Premium women fashion · Egypt · Summer 2025 campaign
      </div>
    </div>

  </aside>

  {{-- ============================================================
       MAIN CONTENT
       ============================================================ --}}
  <main class="main-content">
    @yield('content')
  </main>

</div>

<script src="{{ asset('js/arena.js') }}"></script>
@stack('scripts')
</body>
</html>
