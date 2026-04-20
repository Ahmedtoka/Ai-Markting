@extends('layouts.app')
@section('title', 'Product Base')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 9 of 16</span>
      <span class="page-eyebrow-phase">Strategy Phase</span>
    </div>
    <h1 class="page-title">Product Base</h1>
    <p class="page-subtitle">Arena pulled all products from the Noir Atelier website. Select the products you want Ideas Engine to use. Each idea will be tied to one or more of your selected products.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">Add Product Manually</button>
    <a href="{{ route('ideas') }}" class="btn btn-primary">Generate Ideas →</a>
  </div>
</div>

<div class="metrics-row">
  <div class="metric-card">
    <div class="metric-label">Products Detected</div>
    <div class="metric-value blue">12</div>
    <div class="metric-meta">From website scan</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Selected for Ideas</div>
    <div class="metric-value green">4</div>
    <div class="metric-meta">3 hero · 1 support</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Price Range</div>
    <div class="metric-value">899–1,699</div>
    <div class="metric-meta">EGP · Upper mid-market</div>
  </div>
  <div class="metric-card">
    <div class="metric-label">Categories</div>
    <div class="metric-value amber">3</div>
    <div class="metric-meta">Dresses · Sets · Tops</div>
  </div>
</div>

<div class="filter-bar">
  <div class="filter-search">
    <span>🔍</span>
    <input type="text" placeholder="Search products...">
  </div>
  <div class="filter-chip active">All Categories</div>
  <div class="filter-chip">Dresses</div>
  <div class="filter-chip">Sets</div>
  <div class="filter-chip">Tops</div>
  <div class="filter-chip">Hero Only</div>
  <div style="margin-left:auto; font-size:12px; color:var(--text-secondary);">4 of 12 selected</div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">Website Products</div>
    <div class="card-subtitle">Pulled from the Noir Atelier website. Mark products as Hero, High Priority, or Support to guide the Ideas Engine weighting.</div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Select</th>
          <th>Product</th>
          <th>Category</th>
          <th>Price</th>
          <th>Arena Priority Tag</th>
          <th>Why This Priority</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr style="background:rgba(76,119,219,.05);">
          <td><input type="checkbox" checked></td>
          <td>
            <div class="td-label">Ivory Linen Summer Dress</div>
            <div class="td-sub">Lightweight · Occasion / Casual crossover</div>
          </td>
          <td>Dresses</td>
          <td><strong>1,299 EGP</strong></td>
          <td><span class="tag tag-amber">★ Hero Product</span></td>
          <td style="font-size:12px; color:var(--text-secondary);">Most visible product in website imagery. Strong styling versatility. Competitor reel format ideal.</td>
          <td><span class="pill pill-done pill-no-dot">In ideas</span></td>
        </tr>
        <tr style="background:rgba(76,119,219,.05);">
          <td><input type="checkbox" checked></td>
          <td>
            <div class="td-label">Sand Beige Wrap Set</div>
            <div class="td-sub">Coord set · Brunch / Office ready</div>
          </td>
          <td>Sets</td>
          <td><strong>1,499 EGP</strong></td>
          <td><span class="tag">High Priority</span></td>
          <td style="font-size:12px; color:var(--text-secondary);">Strong visual pairing potential. Good for styling carousel with accessories. Occasion-led content angle.</td>
          <td><span class="pill pill-done pill-no-dot">In ideas</span></td>
        </tr>
        <tr style="background:rgba(76,119,219,.05);">
          <td><input type="checkbox" checked></td>
          <td>
            <div class="td-label">Light Mocha Occasion Dress</div>
            <div class="td-sub">Evening / Event appropriate · Limited stock</div>
          </td>
          <td>Dresses</td>
          <td><strong>1,699 EGP</strong></td>
          <td><span class="tag tag-amber">★ Hero Product</span></td>
          <td style="font-size:12px; color:var(--text-secondary);">Highest price point. Ideal for urgency-led sales post with limited stock messaging. High conversion potential.</td>
          <td><span class="pill pill-done pill-no-dot">In ideas</span></td>
        </tr>
        <tr style="background:rgba(76,119,219,.05);">
          <td><input type="checkbox" checked></td>
          <td>
            <div class="td-label">Soft White Everyday Shirt</div>
            <div class="td-sub">Daily wear · Layering piece</div>
          </td>
          <td>Tops</td>
          <td><strong>899 EGP</strong></td>
          <td><span class="tag">Support Product</span></td>
          <td style="font-size:12px; color:var(--text-secondary);">Entry price point. Good secondary product for styling bundles alongside hero dresses.</td>
          <td><span class="pill pill-done pill-no-dot">In ideas</span></td>
        </tr>
        <tr>
          <td><input type="checkbox"></td>
          <td>
            <div class="td-label">Terracotta Pleated Skirt</div>
            <div class="td-sub">Summer casual · Weekend wear</div>
          </td>
          <td>Skirts</td>
          <td><strong>1,099 EGP</strong></td>
          <td><span class="tag" style="opacity:.6;">Untagged</span></td>
          <td style="font-size:12px; color:var(--text-secondary);">Not enough visibility data from website scan. May be a new or hidden product.</td>
          <td><span class="pill pill-queued pill-no-dot">Optional</span></td>
        </tr>
        <tr>
          <td><input type="checkbox"></td>
          <td>
            <div class="td-label">Off-White Maxi Dress</div>
            <div class="td-sub">Formal / Beach · Limited edition</div>
          </td>
          <td>Dresses</td>
          <td><strong>1,850 EGP</strong></td>
          <td><span class="tag" style="opacity:.6;">Untagged</span></td>
          <td style="font-size:12px; color:var(--text-secondary);">Highest price detected. Website page was partially unavailable during scan. Needs manual verification.</td>
          <td><span class="pill pill-queued pill-no-dot">Optional</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

{{-- Product Pairing Guide --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">💡 Multi-Product Pairing Suggestions</div>
    <div class="card-subtitle">Ideas Engine supports multi-product ideas — a primary product with supporting items. These natural pairings are detected from your product catalog.</div>
  </div>
  <div class="grid grid-3" style="gap:var(--sp-4);">
    <div class="panel">
      <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--amber); margin-bottom:var(--sp-3);">Summer Outfit Bundle 1</div>
      <div style="font-size:14px; font-weight:700; margin-bottom:var(--sp-2);">★ Ivory Linen Dress</div>
      <div style="font-size:12px; color:var(--text-secondary);">+ Soft White Shirt (layering)<br>+ Suggested accessories styling context</div>
      <div style="margin-top:var(--sp-3);"><span class="tag tag-green">Styling reel candidate</span></div>
    </div>
    <div class="panel">
      <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--cyan); margin-bottom:var(--sp-3);">Occasion Bundle</div>
      <div style="font-size:14px; font-weight:700; margin-bottom:var(--sp-2);">★ Light Mocha Occasion Dress</div>
      <div style="font-size:12px; color:var(--text-secondary);">+ Evening accessories styling<br>+ Event context (dinner, wedding guest)</div>
      <div style="margin-top:var(--sp-3);"><span class="tag tag-amber">Hero sales post candidate</span></div>
    </div>
    <div class="panel">
      <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--purple); margin-bottom:var(--sp-3);">Day-to-Night Bundle</div>
      <div style="font-size:14px; font-weight:700; margin-bottom:var(--sp-2);">★ Sand Beige Wrap Set</div>
      <div style="font-size:12px; color:var(--text-secondary);">+ Soft White Shirt (add-on top)<br>+ Day office → evening transition</div>
      <div style="margin-top:var(--sp-3);"><span class="tag tag-purple">Campaign series candidate</span></div>
    </div>
  </div>
</div>

<div class="flex justify-end">
  <a href="{{ route('ideas') }}" class="btn btn-primary btn-lg">Generate Ideas with Selected Products →</a>
</div>

@endsection
