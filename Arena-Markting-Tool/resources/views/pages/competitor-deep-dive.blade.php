@extends('layouts.app')
@section('title', 'Competitor Deep Dive — Luna Edit')

@section('content')

<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 5 of 16</span>
      <span class="page-eyebrow-phase">Research Phase · Competitor 1 of 3</span>
    </div>
    <h1 class="page-title">Deep Dive — Luna Edit</h1>
    <p class="page-subtitle">Understanding why this competitor works — not just what its numbers look like. All analysis based on the last 30 days of public activity.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">← Atelier Bloom</button>
    <button class="btn btn-ghost">Veloura →</button>
    <a href="{{ route('analysis') }}" class="btn btn-primary">Continue to Market Intelligence →</a>
  </div>
</div>

{{-- Competitor Summary Strip --}}
<div class="card card-accent">
  <div style="display:flex; align-items:flex-start; gap:var(--sp-5); flex-wrap:wrap;">
    <div class="competitor-avatar" style="width:64px; height:64px; font-size:28px; border-radius:var(--r-lg);">👗</div>
    <div style="flex:1; min-width:0;">
      <div style="display:flex; align-items:center; gap:var(--sp-3); flex-wrap:wrap; margin-bottom:var(--sp-3);">
        <h2 style="font-size:20px; font-weight:800; margin:0;">Luna Edit</h2>
        <span class="tag tag-green">High Match</span>
        <span class="tag">184K followers</span>
        <span class="tag">6.2% engagement</span>
      </div>
      <div style="font-size:13px; color:var(--text-secondary); line-height:1.65; max-width:640px;">
        <strong style="color:var(--text-primary);">Core strength:</strong> Consistent styling-led reels with direct price communication and high-frequency publishing. The brand most directly competes with Noir Atelier on audience and product type.
      </div>
    </div>
    <div class="grid grid-2" style="gap:var(--sp-3); min-width:240px;">
      <div class="metric-card" style="padding:var(--sp-3);">
        <div class="metric-label">Publishing</div>
        <div style="font-size:18px; font-weight:900; color:var(--amber);">6/week</div>
        <div class="metric-meta">High consistency</div>
      </div>
      <div class="metric-card" style="padding:var(--sp-3);">
        <div class="metric-label">Dominant Format</div>
        <div style="font-size:18px; font-weight:900; color:var(--cyan);">Reels</div>
        <div class="metric-meta">72% of output</div>
      </div>
    </div>
  </div>
</div>

{{-- Tabs --}}
<div class="tabs">
  <button class="tab active" data-tab="overview">Overview</button>
  <button class="tab" data-tab="patterns">Content Patterns</button>
  <button class="tab" data-tab="top-content">Top Performing Content</button>
  <button class="tab" data-tab="strategy">Strategy Breakdown</button>
  <button class="tab" data-tab="sw">Strengths & Weaknesses</button>
</div>

{{-- Tab: Overview --}}
<div class="tab-panel active" data-panel="overview">
  <div class="grid grid-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Positioning & Strategy</div></div>
      <div class="flex flex-col gap-4">
        <div class="insight-item">
          <div class="insight-item-label">Core Positioning</div>
          <div class="insight-item-value">Affordable premium womenswear for the modern Egyptian woman. Strong emphasis on styling context — showing how to wear, not just what to wear.</div>
        </div>
        <div class="insight-item">
          <div class="insight-item-label">Content Strategy</div>
          <div class="insight-item-value">Reels-first. Every product is shown in motion, in context, on a model. Static posts are used for sales and offer communication only. No editorial-only content.</div>
        </div>
        <div class="insight-item">
          <div class="insight-item-label">Sales Behavior</div>
          <div class="insight-item-value">Aggressive price communication in captions and first story frame. Urgency framing ("limited pieces") visible 3–4x per week. Price appears in 68% of posts reviewed.</div>
        </div>
        <div class="insight-item">
          <div class="insight-item-label">Visual Style</div>
          <div class="insight-item-value">Warm tones, natural light, outdoor styling. More lifestyle-adjacent than editorial. Feels accessible and aspirational at the same time.</div>
        </div>
        <div class="insight-item">
          <div class="insight-item-label">Hero Product Focus</div>
          <div class="insight-item-value">Dresses (55%), Sets (30%), Tops (15%). High repeat coverage of 3–4 hero SKUs per month. Each product gets 2–3 content exposures.</div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><div class="card-title">Content Format Mix (Last 30 Days)</div></div>
      <div class="flex flex-col gap-4">
        <div>
          <div class="bar-label-row"><strong>Reels</strong><span style="color:var(--green);">72% — Dominant</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:72%"></div></div>
        </div>
        <div>
          <div class="bar-label-row"><strong>Static Posts</strong><span>18%</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:18%; background:linear-gradient(90deg,var(--indigo),var(--blue-mid));"></div></div>
        </div>
        <div>
          <div class="bar-label-row"><strong>Carousels</strong><span>10%</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:10%; background:linear-gradient(90deg,var(--purple),var(--indigo));"></div></div>
        </div>

        <div class="divider"></div>

        <div>
          <div class="bar-label-row"><strong>Sales / Offer Content</strong><span style="color:var(--amber);">45%</span></div>
          <div class="bar-track"><div class="bar-fill amber" style="width:45%"></div></div>
        </div>
        <div>
          <div class="bar-label-row"><strong>Styling / Inspiration</strong><span>38%</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:38%"></div></div>
        </div>
        <div>
          <div class="bar-label-row"><strong>Brand / Campaign</strong><span>17%</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:17%; background:linear-gradient(90deg,var(--teal),var(--cyan));"></div></div>
        </div>

        <div class="notice notice-info">
          <span class="notice-icon">📊</span>
          <div>Comparing to Noir Atelier: <strong style="color:var(--red);">Reels gap is 51 percentage points.</strong> This is the single largest content format gap in the competitive set.</div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Tab: Content Patterns --}}
<div class="tab-panel" data-panel="patterns" style="display:none;">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Recurring Content Patterns</div>
      <div class="card-subtitle">Patterns that appear more than twice in the last 30 days and show consistent visible engagement.</div>
    </div>
    <div class="flex flex-col gap-4">
      <div class="panel" style="border-color:rgba(93,232,176,.2);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:var(--sp-3);">
          <div>
            <div style="font-size:14px; font-weight:700; margin-bottom:4px;">👗 Try-On Styling Reel — "X ways to wear"</div>
            <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Reel</span><span class="tag">Styling</span><span class="tag tag-green">High engagement</span>
            </div>
          </div>
          <span style="font-size:11px; color:var(--text-muted); white-space:nowrap;">Seen 6× in 30 days</span>
        </div>
        <div class="grid grid-3" style="gap:var(--sp-4);">
          <div><div class="insight-item-label">What it is</div><div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px;">Model wears one product multiple ways — morning look, evening look, casual option.</div></div>
          <div><div class="insight-item-label">Why it works</div><div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px;">Answers the buyer's core question: "what would I actually do with this?" Reduces purchase hesitation.</div></div>
          <div><div class="insight-item-label">Opportunity for us</div><div style="font-size:12.5px; color:var(--green); margin-top:4px; font-weight:600;">Direct opportunity. Our hero dresses are ideal for this format. Immediate win.</div></div>
        </div>
      </div>

      <div class="panel" style="border-color:rgba(255,201,92,.2);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:var(--sp-3);">
          <div>
            <div style="font-size:14px; font-weight:700; margin-bottom:4px;">💰 Hero Product + Price + Urgency</div>
            <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Static</span><span class="tag">Sales</span><span class="tag tag-amber">Conversion driver</span>
            </div>
          </div>
          <span style="font-size:11px; color:var(--text-muted); white-space:nowrap;">Seen 8× in 30 days</span>
        </div>
        <div class="grid grid-3" style="gap:var(--sp-4);">
          <div><div class="insight-item-label">What it is</div><div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px;">Product on clean background, price stated clearly in caption, "limited pieces" or "DM to order" CTA.</div></div>
          <div><div class="insight-item-label">Why it works</div><div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px;">Removes ambiguity. Price transparency + scarcity = faster decisions. The caption does the selling.</div></div>
          <div><div class="insight-item-label">Opportunity for us</div><div style="font-size:12.5px; color:var(--amber); margin-top:4px; font-weight:600;">We're not doing this at all. Easy, high-impact change with no new shoot required.</div></div>
        </div>
      </div>

      <div class="panel">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:var(--sp-3);">
          <div>
            <div style="font-size:14px; font-weight:700; margin-bottom:4px;">🌅 Occasion-Led Dressing</div>
            <div style="display:flex; gap:var(--sp-2); flex-wrap:wrap;">
              <span class="tag">Reel</span><span class="tag">Lifestyle</span><span class="tag">Branding</span>
            </div>
          </div>
          <span style="font-size:11px; color:var(--text-muted); white-space:nowrap;">Seen 4× in 30 days</span>
        </div>
        <div class="grid grid-3" style="gap:var(--sp-4);">
          <div><div class="insight-item-label">What it is</div><div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px;">Product is presented in a specific occasion context — brunch, office, casual Friday, evening event.</div></div>
          <div><div class="insight-item-label">Why it works</div><div style="font-size:12.5px; color:var(--text-secondary); margin-top:4px;">Helps audience visualize use case. Builds desire beyond the product itself. Expands the story.</div></div>
          <div><div class="insight-item-label">Reusable?</div><div style="font-size:12.5px; color:var(--cyan); margin-top:4px; font-weight:600;">Yes. Works well paired with multi-product bundles — dress + accessories + bag.</div></div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Tab: Top Performing Content --}}
<div class="tab-panel" data-panel="top-content" style="display:none;">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Top Performing Content (Last 30 Days)</div>
      <div class="card-subtitle">Posts with the strongest visible engagement signals. Each one is analyzed for why it performed and what it means for your brand.</div>
    </div>
    <div class="flex flex-col gap-4">
      <div class="evidence-card">
        <div class="evidence-thumb">🎬</div>
        <div class="evidence-content">
          <div class="evidence-title">Try-On Reel — "3 ways to style the ivory dress"</div>
          <div class="evidence-desc">Strong comments, high save rate signal, and repeat format. Model wears the same dress three ways with different accessories each time. 47 visible comments, majority purchase intent.</div>
          <div class="evidence-tags">
            <span class="tag">Reel</span><span class="tag">Styling</span><span class="tag tag-green">High engagement</span>
          </div>
          <div style="margin-top:var(--sp-3); font-size:12px; color:var(--cyan);">💡 Business purpose: Reduces purchase hesitation. Answers "what will I actually wear it to?" Directly drives DM inquiries.</div>
          <a href="#" style="font-size:11.5px; margin-top:var(--sp-2); display:inline-block;">Open post reference →</a>
        </div>
      </div>

      <div class="evidence-card">
        <div class="evidence-thumb">📸</div>
        <div class="evidence-content">
          <div class="evidence-title">Hero Product Drop — Sand Wrap Set with price</div>
          <div class="evidence-desc">Price in caption (1,250 EGP), "only 4 pieces left" in first line. Clean studio shot. Comments dominated by "link?" and heart emojis. Highest comment-to-follower ratio of the month.</div>
          <div class="evidence-tags">
            <span class="tag">Static</span><span class="tag">Sales</span><span class="tag tag-amber">Conversion peak</span>
          </div>
          <div style="margin-top:var(--sp-3); font-size:12px; color:var(--cyan);">💡 Business purpose: Direct sales driver. Scarcity + price + clean visual = fastest path to purchase decision.</div>
          <a href="#" style="font-size:11.5px; margin-top:var(--sp-2); display:inline-block;">Open post reference →</a>
        </div>
      </div>

      <div class="evidence-card">
        <div class="evidence-thumb">🎞️</div>
        <div class="evidence-content">
          <div class="evidence-title">Brunch Look Reel — "Saturday morning done right"</div>
          <div class="evidence-desc">Occasion-framed reel. Outdoor lighting, model in motion, casual caption referencing the weekend. High reach relative to followers. Strong save indicator from comments referencing "later" and tags.</div>
          <div class="evidence-tags">
            <span class="tag">Reel</span><span class="tag">Occasion</span><span class="tag">Lifestyle</span>
          </div>
          <div style="margin-top:var(--sp-3); font-size:12px; color:var(--cyan);">💡 Business purpose: Brand discovery. This type of post brings new followers who didn't know the brand existed. Long-tail visibility.</div>
          <a href="#" style="font-size:11.5px; margin-top:var(--sp-2); display:inline-block;">Open post reference →</a>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Tab: Strategy --}}
<div class="tab-panel" data-panel="strategy" style="display:none;">
  <div class="grid grid-2">
    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-5);">🧠 Strategy Breakdown</div>
      <div class="flex flex-col gap-4">
        <div class="panel" style="border-color:rgba(76,119,219,.25);">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--blue-bright); margin-bottom:var(--sp-2);">Traffic Strategy</div>
          <div style="font-size:13px; color:var(--text-secondary); line-height:1.7;">Reels → profile visit → story → DM → sale. The reel is the discovery mechanism. Stories convert. DM is the final step. This is a short, efficient funnel for a product business.</div>
        </div>
        <div class="panel" style="border-color:rgba(255,201,92,.2);">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--amber); margin-bottom:var(--sp-2);">Conversion Strategy</div>
          <div style="font-size:13px; color:var(--text-secondary); line-height:1.7;">Price transparency removes the DM-to-ask friction. Scarcity language accelerates the timeline. Clear CTAs in every caption pointing to DM, link in bio, or story swipe-up.</div>
        </div>
        <div class="panel" style="border-color:rgba(93,232,176,.2);">
          <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--green); margin-bottom:var(--sp-2);">Retention Strategy</div>
          <div style="font-size:13px; color:var(--text-secondary); line-height:1.7;">High posting frequency means the brand is always visible without depending on algorithm boosts. Styling diversity means existing buyers come back to see new looks with products they already own.</div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-5);">📐 Content Calendar Behavior</div>
      <div class="flex flex-col gap-4">
        <div class="insight-item">
          <div class="insight-item-label">Monday / Tuesday</div>
          <div class="insight-item-value">Styling reels. Week-start visibility push. Highest engagement days in this category.</div>
        </div>
        <div class="insight-item">
          <div class="insight-item-label">Wednesday / Thursday</div>
          <div class="insight-item-value">Hero product sales posts. Mid-week conversion push when buying intent is highest for fashion categories.</div>
        </div>
        <div class="insight-item">
          <div class="insight-item-label">Friday / Weekend</div>
          <div class="insight-item-value">Occasion-led lifestyle reels. Brunch, weekend looks, events. Softer tone, discovery-focused.</div>
        </div>
        <div class="notice notice-amber" style="margin-top:var(--sp-2);">
          <span class="notice-icon">💡</span>
          This is a deliberate weekly rhythm — not random. Noir Atelier does not have an equivalent publishing pattern.
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Tab: Strengths & Weaknesses --}}
<div class="tab-panel" data-panel="sw" style="display:none;">
  <div class="grid grid-2">
    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-4); color:var(--green);">✅ Strengths</div>
      <div class="flex flex-col gap-3">
        <div class="panel" style="border-color:rgba(93,232,176,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">Publishing consistency</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">6 posts per week, consistent for the past 3 months. The algorithm rewards this with sustained reach.</div>
        </div>
        <div class="panel" style="border-color:rgba(93,232,176,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">Reels execution quality</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">Good production quality without being over-produced. Feels native to the platform — not corporate.</div>
        </div>
        <div class="panel" style="border-color:rgba(93,232,176,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">Price transparency</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">Price in almost every post. Removes friction. Builds trust. Buyers know what they're getting into before they DM.</div>
        </div>
        <div class="panel" style="border-color:rgba(93,232,176,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">Styling context</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">Every product is shown with a reason to buy, not just a display of the item. This reduces purchase hesitation significantly.</div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-title" style="margin-bottom:var(--sp-4); color:var(--red);">⚠️ Weaknesses</div>
      <div class="flex flex-col gap-3">
        <div class="panel" style="border-color:rgba(255,112,135,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">Low storytelling depth</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">Content is transactional. Moves fast between products. No narrative arc, no campaign memory. Audience loyalty likely driven by price, not brand love.</div>
        </div>
        <div class="panel" style="border-color:rgba(255,112,135,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">No UGC or social proof</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">Zero customer content visible. No reviews, testimonials, or reshared buyer posts. This is a white space in the category — whoever moves first wins it.</div>
        </div>
        <div class="panel" style="border-color:rgba(255,112,135,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">Limited product education</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">No "how to care for it," "what it's made of," or fabric/quality content. Missing the premium justification layer.</div>
        </div>
        <div class="panel" style="border-color:rgba(255,112,135,.15);">
          <div style="font-size:13px; font-weight:700; margin-bottom:4px;">Weak brand identity anchoring</div>
          <div style="font-size:12px; color:var(--text-secondary); line-height:1.6;">Very product-forward, but no consistent brand story, values communication, or ethos. If a cheaper competitor copies the format, differentiation breaks down.</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="flex justify-end" style="margin-top:var(--sp-2);">
  <a href="{{ route('analysis') }}" class="btn btn-primary btn-lg">Continue to Market Intelligence →</a>
</div>

@push('scripts')
<script>
// Tab switching for deep dive
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', function() {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.style.display = 'none');
    this.classList.add('active');
    const panel = document.querySelector('[data-panel="' + this.dataset.tab + '"]');
    if (panel) panel.style.display = 'block';
  });
});
</script>
@endpush

@endsection
