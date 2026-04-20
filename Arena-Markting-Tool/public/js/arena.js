/* ==========================================================================
   ARENA BRAND COPILOT — Frontend Interactions
   Prototype-only JS: wizard, tabs, kanban simulation, toggles
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {

  /* ------------------------------------------------------------------
     WIZARD LOGIC
     ------------------------------------------------------------------ */
  const wizardWrap = document.querySelector('.wizard-wrap');
  if (wizardWrap) {
    const panels     = document.querySelectorAll('.wizard-panel');
    const trackSteps = document.querySelectorAll('.wizard-track-step');
    const nextBtns   = document.querySelectorAll('[data-wizard-next]');
    const prevBtns   = document.querySelectorAll('[data-wizard-prev]');
    const counter    = document.querySelector('.wizard-counter');
    let current = 0;

    function goToStep(n) {
      const total = panels.length;
      if (n < 0 || n >= total) return;

      panels.forEach((p, i) => {
        p.classList.toggle('active', i === n);
      });

      trackSteps.forEach((s, i) => {
        s.classList.remove('active', 'done');
        if (i < n)  s.classList.add('done');
        if (i === n) s.classList.add('active');
      });

      if (counter) counter.textContent = `Step ${n + 1} of ${total}`;

      current = n;

      // Scroll to top of wizard
      wizardWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    nextBtns.forEach(btn => {
      btn.addEventListener('click', () => goToStep(current + 1));
    });

    prevBtns.forEach(btn => {
      btn.addEventListener('click', () => goToStep(current - 1));
    });

    goToStep(0);
  }

  /* ------------------------------------------------------------------
     PLATFORM TOGGLE (Brand Input Step 3)
     ------------------------------------------------------------------ */
  document.querySelectorAll('.platform-toggle').forEach(toggle => {
    toggle.addEventListener('click', function () {
      this.classList.toggle('selected');
      const urlInput = this.querySelector('.platform-url-input');
      if (urlInput) {
        urlInput.style.display = this.classList.contains('selected') ? 'block' : 'none';
      }
    });
  });

  /* ------------------------------------------------------------------
     GOAL MULTI-SELECT (Brand Input Step 4)
     ------------------------------------------------------------------ */
  document.querySelectorAll('.goal-option').forEach(opt => {
    opt.addEventListener('click', function () {
      this.classList.toggle('selected');
      const check = this.querySelector('.goal-check');
      if (check) {
        check.innerHTML = this.classList.contains('selected') ? '✓' : '';
      }
    });
  });

  /* ------------------------------------------------------------------
     RESEARCH BLOCK CHECKBOXES (Brand Input Step 5)
     ------------------------------------------------------------------ */
  document.querySelectorAll('.research-block-item').forEach(item => {
    item.addEventListener('click', function (e) {
      if (e.target.type === 'checkbox') return; // native
      const cb = this.querySelector('input[type="checkbox"]');
      if (cb) cb.checked = !cb.checked;
      this.classList.toggle('checked', cb ? cb.checked : false);
    });

    const cb = item.querySelector('input[type="checkbox"]');
    if (cb && cb.checked) item.classList.add('checked');
  });

  /* ------------------------------------------------------------------
     TABS
     ------------------------------------------------------------------ */
  document.querySelectorAll('.tabs').forEach(tabGroup => {
    const tabs = tabGroup.querySelectorAll('.tab');
    const targetAttr = tabGroup.dataset.tabGroup;

    tabs.forEach(tab => {
      tab.addEventListener('click', function () {
        tabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');

        if (targetAttr) {
          document.querySelectorAll(`[data-tab-group="${targetAttr}"] .tab-panel`).forEach(p => {
            p.classList.toggle('active', p.dataset.panel === this.dataset.tab);
          });
        }

        // Generic: look for sibling tab panels in same parent card
        const card = this.closest('.card');
        if (card) {
          const panels = card.querySelectorAll('.tab-panel');
          if (panels.length > 0) {
            panels.forEach(p => {
              p.classList.toggle('active', p.dataset.panel === this.dataset.tab);
            });
          }
        }
      });
    });
  });

  /* ------------------------------------------------------------------
     COMPETITOR SELECT BUTTONS
     ------------------------------------------------------------------ */
  document.querySelectorAll('.competitor-select-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const card = this.closest('.competitor-card');
      if (!card) return;
      card.classList.toggle('selected');
      this.textContent = card.classList.contains('selected') ? '✓ Selected' : 'Select';
    });
  });

  /* ------------------------------------------------------------------
     IDEA CARD TOGGLE
     ------------------------------------------------------------------ */
  document.querySelectorAll('.idea-card').forEach(card => {
    card.addEventListener('click', function (e) {
      if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') return;
      this.classList.toggle('selected');
      const check = this.querySelector('.idea-card-check');
      if (check) check.innerHTML = this.classList.contains('selected') ? '✓' : '';
    });
  });

  /* ------------------------------------------------------------------
     EXECUTION DECISION TOGGLE (AI vs Manual)
     ------------------------------------------------------------------ */
  document.querySelectorAll('.decision-type-row').forEach(row => {
    const opts = row.querySelectorAll('.decision-option');
    opts.forEach(opt => {
      opt.addEventListener('click', function () {
        opts.forEach(o => o.classList.remove('ai-selected', 'manual-selected'));
        if (this.dataset.type === 'ai') this.classList.add('ai-selected');
        else this.classList.add('manual-selected');

        // Show/hide downstream notice
        const card = this.closest('.decision-card');
        if (card) {
          const notice = card.querySelector('.decision-notice');
          if (notice) {
            notice.textContent = this.dataset.type === 'ai'
              ? '→ This idea will move directly to the Posting Plan once content is generated.'
              : '→ This idea will be routed to the Production Planner for manual shoot and editing.';
            notice.style.display = 'block';
          }
        }
      });
    });
  });

  /* ------------------------------------------------------------------
     KANBAN CARD DRAG SIMULATION
     ------------------------------------------------------------------ */
  const kanbanCards = document.querySelectorAll('.kanban-card');
  kanbanCards.forEach(card => {
    card.addEventListener('mousedown', function () {
      this.style.opacity = '.85';
      this.style.transform = 'rotate(1.5deg) scale(1.02)';
    });
    card.addEventListener('mouseup', function () {
      this.style.opacity = '';
      this.style.transform = '';
    });
    card.addEventListener('mouseleave', function () {
      this.style.opacity = '';
      this.style.transform = '';
    });
  });

  /* ------------------------------------------------------------------
     KANBAN COLUMN DROP ZONES (visual only)
     ------------------------------------------------------------------ */
  const kanbanCols = document.querySelectorAll('.kanban-col-body');
  kanbanCols.forEach(col => {
    col.addEventListener('dragover', function (e) {
      e.preventDefault();
      this.style.background = 'rgba(76,119,219,.08)';
      this.style.borderRadius = 'var(--r-lg)';
    });
    col.addEventListener('dragleave', function () {
      this.style.background = '';
    });
    col.addEventListener('drop', function () {
      this.style.background = '';
    });
  });

  /* ------------------------------------------------------------------
     POSTING PLAN — Post slot click detail
     ------------------------------------------------------------------ */
  document.querySelectorAll('.post-slot').forEach(slot => {
    slot.addEventListener('click', function () {
      this.style.transform = 'scale(.97)';
      setTimeout(() => { this.style.transform = ''; }, 150);
    });
  });

  /* ------------------------------------------------------------------
     TABLE ROW CHECKBOXES
     ------------------------------------------------------------------ */
  document.querySelectorAll('tbody tr').forEach(row => {
    const cb = row.querySelector('input[type="checkbox"]');
    if (!cb) return;
    row.addEventListener('click', function (e) {
      if (e.target.type === 'checkbox') return;
      cb.checked = !cb.checked;
      row.style.background = cb.checked ? 'rgba(76,119,219,.05)' : '';
    });
    if (cb.checked) row.style.background = 'rgba(76,119,219,.05)';
  });

  /* ------------------------------------------------------------------
     PROGRESS BAR ANIMATION (run once on load)
     ------------------------------------------------------------------ */
  const bars = document.querySelectorAll('.bar-fill');
  bars.forEach(bar => {
    const target = bar.style.width || bar.dataset.width || '0%';
    bar.style.width = '0%';
    requestAnimationFrame(() => {
      setTimeout(() => { bar.style.width = target; }, 200);
    });
  });

  /* ------------------------------------------------------------------
     ACTIVE NAV HIGHLIGHT (sidebar)
     ------------------------------------------------------------------ */
  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-item[href]').forEach(link => {
    if (link.getAttribute('href') === currentPath) {
      link.classList.add('active');
    }
  });

  /* ------------------------------------------------------------------
     FILTER CHIPS — Toggle active
     ------------------------------------------------------------------ */
  document.querySelectorAll('.filter-chip').forEach(chip => {
    chip.addEventListener('click', function () {
      this.classList.toggle('active');
    });
  });

  /* ------------------------------------------------------------------
     ANIMATE IN on page load
     ------------------------------------------------------------------ */
  const animateEls = document.querySelectorAll('.card, .metric-card, .kanban-card');
  animateEls.forEach((el, i) => {
    el.style.animationDelay = `${i * 30}ms`;
    el.classList.add('animate-in');
  });

});
