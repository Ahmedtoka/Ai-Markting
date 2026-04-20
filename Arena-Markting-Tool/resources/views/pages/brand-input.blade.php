@extends('layouts.app')
@section('title', 'Brand Input — Step 1')

@section('content')

{{-- Page Header --}}
<div class="page-header">
  <div class="page-header-text">
    <div class="page-eyebrow">
      <span class="page-eyebrow-step">Step 1 of 16</span>
      <span class="page-eyebrow-phase">Research Phase</span>
    </div>
    <h1 class="page-title">Brand Input</h1>
    <p class="page-subtitle">Tell Arena about your brand in 5 quick steps. The system will infer direction, positioning, and competitor signals — you only need to provide the basics.</p>
  </div>
  <div class="page-actions">
    <button class="btn btn-ghost">Save Draft</button>
    <a href="{{ route('snapshot') }}" class="btn btn-primary">Start AI Research →</a>
  </div>
</div>

{{-- Wizard --}}
<div class="card" style="max-width:860px; margin: 0 auto;">

  {{-- Wizard Step Track --}}
  <div class="wizard-track" style="margin-bottom:var(--sp-8); padding:0 var(--sp-4);">
    <div class="wizard-track-step active" data-wstep="0">
      <div class="wizard-step-bubble">1</div>
      <div class="wizard-step-label">Brand</div>
    </div>
    <div class="wizard-track-step" data-wstep="1">
      <div class="wizard-step-bubble">2</div>
      <div class="wizard-step-label">Main Channels</div>
    </div>
    <div class="wizard-track-step" data-wstep="2">
      <div class="wizard-step-bubble">3</div>
      <div class="wizard-step-label">More Platforms</div>
    </div>
    <div class="wizard-track-step" data-wstep="3">
      <div class="wizard-step-bubble">4</div>
      <div class="wizard-step-label">Goals</div>
    </div>
    <div class="wizard-track-step" data-wstep="4">
      <div class="wizard-step-bubble">5</div>
      <div class="wizard-step-label">Confirm</div>
    </div>
  </div>

  <div class="wizard-wrap">

    {{-- Step 1: Brand Identity --}}
    <div class="wizard-panel active">
      <div class="wizard-intro">
        <div class="wizard-intro-icon">🏷️</div>
        <h2>Tell us about your brand</h2>
        <p>Two fields. That's it. We'll figure out the rest from your Instagram and website.</p>
      </div>

      <div class="grid grid-2" style="margin-top:var(--sp-6); gap:var(--sp-5);">
        <div class="field">
          <label class="field-label">Brand Name</label>
          <input type="text" placeholder="e.g. Noir Atelier" value="Noir Atelier">
          <span class="field-hint">The exact brand name as it appears on Instagram and your website.</span>
        </div>
        <div class="field">
          <label class="field-label">Industry / Category</label>
          <select>
            <option>Fashion — Women Wear</option>
            <option>Fashion — Men Wear</option>
            <option>Fashion — Accessories</option>
            <option>Beauty & Skincare</option>
            <option>Food & Beverage</option>
            <option>Home & Lifestyle</option>
            <option>Fitness & Wellness</option>
            <option>Tech & Electronics</option>
            <option>Other</option>
          </select>
          <span class="field-hint">This helps Arena calibrate competitor discovery and gap logic.</span>
        </div>
      </div>

      <div class="notice notice-info" style="margin-top:var(--sp-6);">
        <span class="notice-icon">ℹ️</span>
        Arena focuses on the Egyptian market first, then MENA. All research and analysis will reflect this geographic priority.
      </div>

      <div class="wizard-footer">
        <span class="wizard-counter">Step 1 of 5</span>
        <button class="btn btn-primary" data-wizard-next>Continue →</button>
      </div>
    </div>

    {{-- Step 2: Instagram + Website --}}
    <div class="wizard-panel">
      <div class="wizard-intro">
        <div class="wizard-intro-icon">📱</div>
        <h2>Your two primary sources</h2>
        <p>Instagram is analyzed first. The website pulls product data, pricing, and structure. Both together give Arena the full picture.</p>
      </div>

      <div class="grid grid-2" style="margin-top:var(--sp-6); gap:var(--sp-5);">
        <div class="field">
          <label class="field-label">📸 Instagram Profile URL</label>
          <input type="url" placeholder="instagram.com/yourbrand" value="instagram.com/noiratelier.eg">
          <span class="field-hint">Arena scans the last 30 days of public posts, reels, and bio. Public profile required.</span>
        </div>
        <div class="field">
          <label class="field-label">🌐 Website URL</label>
          <input type="url" placeholder="www.yourbrand.com" value="www.noiratelier.com">
          <span class="field-hint">Arena reads products, pricing, categories, and page structure from your live website.</span>
        </div>
      </div>

      <div class="notice notice-amber" style="margin-top:var(--sp-6);">
        <span class="notice-icon">⚡</span>
        <div>Instagram is the strongest research signal. A public, active account with 30+ posts in the last month gives Arena the best results.</div>
      </div>

      <div class="wizard-footer">
        <button class="btn btn-ghost" data-wizard-prev>← Back</button>
        <span class="wizard-counter">Step 2 of 5</span>
        <button class="btn btn-primary" data-wizard-next>Continue →</button>
      </div>
    </div>

    {{-- Step 3: Additional Platforms --}}
    <div class="wizard-panel">
      <div class="wizard-intro">
        <div class="wizard-intro-icon">🔗</div>
        <h2>Any other platforms?</h2>
        <p>Optional but useful. Select any platform you use and paste in the URL. Arena will include them as secondary research sources.</p>
      </div>

      <div class="platform-grid" style="margin-top:var(--sp-6);">
        <div class="platform-toggle">
          <div class="platform-icon">👥</div>
          <div class="platform-name">Facebook</div>
          <div class="platform-url-input">
            <input type="url" placeholder="facebook.com/yourbrand" onclick="event.stopPropagation()">
          </div>
        </div>
        <div class="platform-toggle">
          <div class="platform-icon">🎵</div>
          <div class="platform-name">TikTok</div>
          <div class="platform-url-input">
            <input type="url" placeholder="tiktok.com/@yourbrand" onclick="event.stopPropagation()">
          </div>
        </div>
        <div class="platform-toggle">
          <div class="platform-icon">▶️</div>
          <div class="platform-name">YouTube</div>
          <div class="platform-url-input">
            <input type="url" placeholder="youtube.com/@yourbrand" onclick="event.stopPropagation()">
          </div>
        </div>
        <div class="platform-toggle">
          <div class="platform-icon">🧵</div>
          <div class="platform-name">Threads</div>
          <div class="platform-url-input">
            <input type="url" placeholder="threads.net/@yourbrand" onclick="event.stopPropagation()">
          </div>
        </div>
        <div class="platform-toggle selected">
          <div class="platform-icon">📍</div>
          <div class="platform-name">Google Business</div>
          <div class="platform-url-input" style="display:block;">
            <input type="url" placeholder="g.page/yourbrand" value="g.page/noiratelier" onclick="event.stopPropagation()">
          </div>
        </div>
        <div class="platform-toggle" style="opacity:.5; cursor:not-allowed;">
          <div class="platform-icon">📌</div>
          <div class="platform-name">Pinterest</div>
          <div style="font-size:10px; color:var(--text-muted); margin-top:4px;">Coming soon</div>
        </div>
      </div>

      <div class="notice notice-info" style="margin-top:var(--sp-5);">
        <span class="notice-icon">ℹ️</span>
        Platforms you don't select will be skipped. You can always add them in a future research run.
      </div>

      <div class="wizard-footer">
        <button class="btn btn-ghost" data-wizard-prev>← Back</button>
        <span class="wizard-counter">Step 3 of 5</span>
        <button class="btn btn-primary" data-wizard-next>Continue →</button>
      </div>
    </div>

    {{-- Step 4: Brief + Goals --}}
    <div class="wizard-panel">
      <div class="wizard-intro">
        <div class="wizard-intro-icon">🎯</div>
        <h2>Brief & 30-day goals</h2>
        <p>Give Arena context about what matters most right now. Select all goals that apply — you can choose multiple.</p>
      </div>

      <div class="field" style="margin-top:var(--sp-6);">
        <label class="field-label">Brand Brief</label>
        <textarea placeholder="Describe your brand, your current challenge, and any context Arena should know about..." style="min-height:80px;">Premium women fashion brand in Egypt. Summer collection is live. We need to map competitors, understand what's working in the market, and generate ideas that can drive both visibility and sales over the next 30 days.</textarea>
        <span class="field-hint">2–5 sentences is enough. Arena uses this to frame all outputs.</span>
      </div>

      <div style="margin-top:var(--sp-6);">
        <div class="section-label" style="margin-bottom:var(--sp-3);">Goals for the next 30 days — select all that apply</div>
        <div class="goal-grid">
          <div class="goal-option selected">
            <div class="goal-check" style="background:var(--blue-bright); border-color:var(--blue-bright); color:#fff;">✓</div>
            <div class="goal-text">📢 Brand Awareness</div>
          </div>
          <div class="goal-option selected">
            <div class="goal-check" style="background:var(--blue-bright); border-color:var(--blue-bright); color:#fff;">✓</div>
            <div class="goal-text">💰 Drive Sales</div>
          </div>
          <div class="goal-option">
            <div class="goal-check"></div>
            <div class="goal-text">🚀 New Product Launch</div>
          </div>
          <div class="goal-option">
            <div class="goal-check"></div>
            <div class="goal-text">👥 Community Growth</div>
          </div>
          <div class="goal-option">
            <div class="goal-check"></div>
            <div class="goal-text">💬 Increase Engagement</div>
          </div>
          <div class="goal-option selected">
            <div class="goal-check" style="background:var(--blue-bright); border-color:var(--blue-bright); color:#fff;">✓</div>
            <div class="goal-text">🏆 Compete with Market Leaders</div>
          </div>
          <div class="goal-option">
            <div class="goal-check"></div>
            <div class="goal-text">📦 Clear Existing Inventory</div>
          </div>
          <div class="goal-option">
            <div class="goal-check"></div>
            <div class="goal-text">🎨 Reposition Brand Identity</div>
          </div>
        </div>
      </div>

      <div class="wizard-footer">
        <button class="btn btn-ghost" data-wizard-prev>← Back</button>
        <span class="wizard-counter">Step 4 of 5</span>
        <button class="btn btn-primary" data-wizard-next>Continue →</button>
      </div>
    </div>

    {{-- Step 5: Research Config + Summary --}}
    <div class="wizard-panel">
      <div class="wizard-intro">
        <div class="wizard-intro-icon">🤖</div>
        <h2>What Arena will do</h2>
        <p>Review your setup and configure which research blocks to run. All are enabled by default — deselect anything you want to skip.</p>
      </div>

      {{-- Summary block --}}
      <div class="panel" style="margin-top:var(--sp-6);">
        <div class="section-label" style="margin-bottom:var(--sp-3);">Your Setup Summary</div>
        <div class="grid grid-2" style="gap:var(--sp-3);">
          <div>
            <div class="insight-item-label">Brand</div>
            <div class="insight-item-value" style="font-weight:700;">Noir Atelier</div>
          </div>
          <div>
            <div class="insight-item-label">Category</div>
            <div class="insight-item-value">Fashion — Women Wear</div>
          </div>
          <div>
            <div class="insight-item-label">Instagram</div>
            <div class="insight-item-value" style="color:var(--text-link);">instagram.com/noiratelier.eg</div>
          </div>
          <div>
            <div class="insight-item-label">Website</div>
            <div class="insight-item-value" style="color:var(--text-link);">www.noiratelier.com</div>
          </div>
          <div>
            <div class="insight-item-label">Additional Platforms</div>
            <div class="insight-item-value">Google Business</div>
          </div>
          <div>
            <div class="insight-item-label">Goals</div>
            <div class="insight-item-value">Awareness · Sales · Compete</div>
          </div>
        </div>
      </div>

      {{-- Research blocks --}}
      <div style="margin-top:var(--sp-6);">
        <div class="section-label">Research blocks to run</div>
        <div class="research-block-list" style="margin-top:var(--sp-3);">
          <label class="research-block-item checked">
            <input type="checkbox" checked>
            <div class="research-block-item-text">
              <div class="research-block-item-title">📖 Read brand bio & page identity</div>
              <div class="research-block-item-desc">Extract positioning language, audience hints, and category signals from Instagram bio and website header.</div>
            </div>
          </label>
          <label class="research-block-item checked">
            <input type="checkbox" checked>
            <div class="research-block-item-text">
              <div class="research-block-item-title">📸 Scan recent Instagram content (last 30 days)</div>
              <div class="research-block-item-desc">Analyze post types, frequency, captions, format mix, and visible engagement patterns.</div>
            </div>
          </label>
          <label class="research-block-item checked">
            <input type="checkbox" checked>
            <div class="research-block-item-text">
              <div class="research-block-item-title">🛍️ Pull website products & prices</div>
              <div class="research-block-item-desc">Extract product categories, price range, hero items, and seasonal emphasis.</div>
            </div>
          </label>
          <label class="research-block-item checked">
            <input type="checkbox" checked>
            <div class="research-block-item-text">
              <div class="research-block-item-title">🔍 Suggest competitor set</div>
              <div class="research-block-item-desc">Discover similar brands by aesthetic, price tier, audience, and content behavior.</div>
            </div>
          </label>
          <label class="research-block-item checked">
            <input type="checkbox" checked>
            <div class="research-block-item-text">
              <div class="research-block-item-title">📊 Build gap map & opportunity brief</div>
              <div class="research-block-item-desc">Compare your brand against the market set and identify where the biggest content gaps are.</div>
            </div>
          </label>
          <label class="research-block-item">
            <input type="checkbox">
            <div class="research-block-item-text">
              <div class="research-block-item-title">🗣️ Scan Google reviews & sentiment</div>
              <div class="research-block-item-desc">Pull customer language and satisfaction signals from Google Business listing.</div>
            </div>
          </label>
        </div>
      </div>

      <div class="notice notice-green" style="margin-top:var(--sp-5);">
        <span class="notice-icon">✅</span>
        <div>Everything looks good. Arena will run all selected research blocks and build your brand snapshot first, before moving into competitor discovery.</div>
      </div>

      <div class="wizard-footer">
        <button class="btn btn-ghost" data-wizard-prev>← Back</button>
        <span class="wizard-counter">Step 5 of 5</span>
        <a href="{{ route('pipeline') }}" class="btn btn-primary" style="font-size:14px; padding:12px 24px;">🚀 Launch Research</a>
      </div>
    </div>

  </div>{{-- /wizard-wrap --}}
</div>

@endsection
