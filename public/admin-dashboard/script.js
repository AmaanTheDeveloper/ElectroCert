/**
 * ElectroCert Admin Dashboard
 * Vanilla JS — UI interactions & Canvas charts
 */

(function () {
  'use strict';

  /* ============================================================
     Sample Data
     ============================================================ */
  const REQUESTS = [
    { id: 'EC-REQ-4821', client: 'MediTech Solutions', type: 'Medical Device', priority: 'high', status: 'progress', submitted: 'Jun 18, 09:14', assigned: 'Dr. Khan' },
    { id: 'EC-REQ-4820', client: 'SignalWave Industries', type: 'Telecom Module', priority: 'med', status: 'pending', submitted: 'Jun 18, 08:52', assigned: 'A. Rahman' },
    { id: 'EC-REQ-4819', client: 'ElectroCorp Ltd.', type: 'Smart Meter', priority: 'high', status: 'review', submitted: 'Jun 17, 16:30', assigned: 'S. Ahmed' },
    { id: 'EC-REQ-4818', client: 'PowerGrid Systems', type: 'HV Switchgear', priority: 'low', status: 'done', submitted: 'Jun 17, 14:05', assigned: 'Dr. Khan' },
    { id: 'EC-REQ-4817', client: 'Nova Automation', type: 'Industrial PLC', priority: 'med', status: 'progress', submitted: 'Jun 17, 11:20', assigned: 'L. Hassan' },
    { id: 'EC-REQ-4816', client: 'GreenEnergy Co.', type: 'Solar Inverter', priority: 'low', status: 'done', submitted: 'Jun 16, 17:45', assigned: 'A. Rahman' },
  ];

  const LINE_DATA = [42, 55, 48, 61, 58, 72, 65, 78, 84, 71, 88, 92, 86, 95];
  const LINE_LABELS = ['Jun 5', 'Jun 6', 'Jun 7', 'Jun 8', 'Jun 9', 'Jun 10', 'Jun 11', 'Jun 12', 'Jun 13', 'Jun 14', 'Jun 15', 'Jun 16', 'Jun 17', 'Jun 18'];

  const BAR_DATA = [
    { label: 'Queued', value: 48, color: '#f59e0b' },
    { label: 'Testing', value: 62, color: '#0ea5e9' },
    { label: 'Review', value: 35, color: '#8b5cf6' },
    { label: 'Approved', value: 91, color: '#10b981' },
    { label: 'Rejected', value: 12, color: '#ef4444' },
  ];

  const DONUT_DATA = [
    { label: 'Medical Devices', value: 32, color: '#0ea5e9' },
    { label: 'Industrial', value: 28, color: '#14b8a6' },
    { label: 'Telecom', value: 18, color: '#8b5cf6' },
    { label: 'Consumer Electronics', value: 14, color: '#6366f1' },
    { label: 'Other', value: 8, color: '#94a3b8' },
  ];

  const SECTION_TITLES = {
    dashboard: { title: 'Dashboard', subtitle: 'Real-time overview of lab automation & certification workflow' },
    samples: { title: 'Samples / Requests', subtitle: 'Manage incoming sample submissions and intake queues' },
    tests: { title: 'Tests / Results', subtitle: 'Review test runs and validate compliance outcomes' },
    certificates: { title: 'Certificates', subtitle: 'Issue, revoke, and audit digital certification records' },
    instruments: { title: 'Instruments / Devices', subtitle: 'Monitor equipment health and calibration schedules' },
    workflow: { title: 'Orders / Workflow', subtitle: 'Configure automation pipelines and fulfillment stages' },
    reports: { title: 'Reports / Analytics', subtitle: 'Generate compliance reports and review KPI trends' },
    users: { title: 'Users / Staff', subtitle: 'Manage lab staff roles and team assignments' },
    notifications: { title: 'Notifications', subtitle: 'System alerts, SLA warnings, and event history' },
    settings: { title: 'Settings', subtitle: 'Configure lab preferences, integrations, and security' },
  };

  /* ============================================================
     DOM References
     ============================================================ */
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const menuBtn = document.getElementById('menuBtn');
  const sidebarClose = document.getElementById('sidebarClose');
  const themeToggle = document.getElementById('themeToggle');
  const pageTitle = document.getElementById('pageTitle');
  const pageSubtitle = document.getElementById('pageSubtitle');
  const navLinks = document.querySelectorAll('.nav-link[data-section]');
  const panels = document.querySelectorAll('.panel[data-panel]');

  /* ============================================================
     Theme
     ============================================================ */
  function initTheme() {
    const saved = localStorage.getItem('ec-admin-theme');
    if (saved) {
      document.documentElement.setAttribute('data-theme', saved);
    }
  }

  function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    const next = current === 'light' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('ec-admin-theme', next);
    redrawCharts();
  }

  function getThemeColors() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    return {
      grid: isDark ? 'rgba(148,163,184,0.12)' : 'rgba(148,163,184,0.25)',
      text: isDark ? '#94a3b8' : '#64748b',
      textLight: isDark ? '#64748b' : '#94a3b8',
      line: '#0ea5e9',
      lineFill: isDark ? 'rgba(14,165,233,0.15)' : 'rgba(14,165,233,0.12)',
    };
  }

  /* ============================================================
     Sidebar (Mobile)
     ============================================================ */
  function openSidebar() {
    sidebar.classList.add('open');
    sidebarOverlay.classList.add('visible');
    sidebarOverlay.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('visible');
    sidebarOverlay.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  menuBtn.addEventListener('click', openSidebar);
  sidebarClose.addEventListener('click', closeSidebar);
  sidebarOverlay.addEventListener('click', closeSidebar);

  /* ============================================================
     Navigation — Section Switching
     ============================================================ */
  function switchSection(sectionId) {
    navLinks.forEach(function (link) {
      link.classList.toggle('active', link.dataset.section === sectionId);
    });

    panels.forEach(function (panel) {
      panel.classList.toggle('active', panel.dataset.panel === sectionId);
    });

    const meta = SECTION_TITLES[sectionId] || SECTION_TITLES.dashboard;
    pageTitle.textContent = meta.title;
    pageSubtitle.textContent = meta.subtitle;

    if (window.innerWidth <= 1024) {
      closeSidebar();
    }

    if (sectionId === 'dashboard') {
      requestAnimationFrame(redrawCharts);
    }
  }

  navLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      switchSection(link.dataset.section);
    });
  });

  themeToggle.addEventListener('click', toggleTheme);

  /* ============================================================
     Stat Counter Animation
     ============================================================ */
  function animateCounters() {
    document.querySelectorAll('.stat-value[data-count]').forEach(function (el) {
      const target = parseInt(el.dataset.count, 10);
      const duration = 1200;
      const start = performance.now();

      function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target).toLocaleString();
        if (progress < 1) requestAnimationFrame(tick);
      }

      requestAnimationFrame(tick);
    });
  }

  /* ============================================================
     Table Population
     ============================================================ */
  function statusClass(status) {
    const map = { pending: 'pending', progress: 'progress', done: 'done', review: 'review' };
    return map[status] || 'pending';
  }

  function statusLabel(status) {
    const map = { pending: 'Pending', progress: 'In Testing', done: 'Completed', review: 'QA Review' };
    return map[status] || status;
  }

  function renderTable() {
    const tbody = document.getElementById('requestsTableBody');
    if (!tbody) return;

    tbody.innerHTML = REQUESTS.map(function (row) {
      return (
        '<tr>' +
          '<td><strong>' + row.id + '</strong></td>' +
          '<td>' + row.client + '</td>' +
          '<td>' + row.type + '</td>' +
          '<td><span class="priority priority--' + row.priority + '">' + row.priority.toUpperCase() + '</span></td>' +
          '<td><span class="status-badge status-badge--' + statusClass(row.status) + '">' + statusLabel(row.status) + '</span></td>' +
          '<td>' + row.submitted + '</td>' +
          '<td>' + row.assigned + '</td>' +
        '</tr>'
      );
    }).join('');
  }

  /* ============================================================
     Canvas Helpers
     ============================================================ */
  function setupCanvas(canvas) {
    const dpr = window.devicePixelRatio || 1;
    const rect = canvas.parentElement.getBoundingClientRect();
    const w = rect.width;
    const h = rect.height;
    canvas.width = w * dpr;
    canvas.height = h * dpr;
    canvas.style.width = w + 'px';
    canvas.style.height = h + 'px';
    const ctx = canvas.getContext('2d');
    ctx.scale(dpr, dpr);
    return { ctx, w, h };
  }

  /* ============================================================
     Line Chart
     ============================================================ */
  function drawLineChart() {
    const canvas = document.getElementById('lineChart');
    if (!canvas) return;

    const { ctx, w, h } = setupCanvas(canvas);
    const colors = getThemeColors();
    const pad = { top: 20, right: 16, bottom: 36, left: 44 };
    const chartW = w - pad.left - pad.right;
    const chartH = h - pad.top - pad.bottom;

    const maxVal = Math.max.apply(null, LINE_DATA) * 1.15;
    const minVal = Math.min.apply(null, LINE_DATA) * 0.85;
    const range = maxVal - minVal;

    ctx.clearRect(0, 0, w, h);

    // Grid lines
    ctx.strokeStyle = colors.grid;
    ctx.lineWidth = 1;
    for (let i = 0; i <= 4; i++) {
      const y = pad.top + (chartH / 4) * i;
      ctx.beginPath();
      ctx.moveTo(pad.left, y);
      ctx.lineTo(w - pad.right, y);
      ctx.stroke();

      const val = Math.round(maxVal - (range / 4) * i);
      ctx.fillStyle = colors.textLight;
      ctx.font = '11px Segoe UI, sans-serif';
      ctx.textAlign = 'right';
      ctx.fillText(val, pad.left - 8, y + 4);
    }

    // Area + line points
    const points = LINE_DATA.map(function (val, i) {
      return {
        x: pad.left + (chartW / (LINE_DATA.length - 1)) * i,
        y: pad.top + chartH - ((val - minVal) / range) * chartH,
      };
    });

    // Gradient fill
    const gradient = ctx.createLinearGradient(0, pad.top, 0, pad.top + chartH);
    gradient.addColorStop(0, colors.lineFill);
    gradient.addColorStop(1, 'rgba(14,165,233,0)');

    ctx.beginPath();
    ctx.moveTo(points[0].x, pad.top + chartH);
    points.forEach(function (p) { ctx.lineTo(p.x, p.y); });
    ctx.lineTo(points[points.length - 1].x, pad.top + chartH);
    ctx.closePath();
    ctx.fillStyle = gradient;
    ctx.fill();

    // Line
    ctx.beginPath();
    ctx.moveTo(points[0].x, points[0].y);
    points.forEach(function (p, i) {
      if (i === 0) return;
      const prev = points[i - 1];
      const cpx = (prev.x + p.x) / 2;
      ctx.bezierCurveTo(cpx, prev.y, cpx, p.y, p.x, p.y);
    });
    ctx.strokeStyle = colors.line;
    ctx.lineWidth = 2.5;
    ctx.lineJoin = 'round';
    ctx.stroke();

    // Dots on last point
    const last = points[points.length - 1];
    ctx.beginPath();
    ctx.arc(last.x, last.y, 5, 0, Math.PI * 2);
    ctx.fillStyle = colors.line;
    ctx.fill();
    ctx.beginPath();
    ctx.arc(last.x, last.y, 9, 0, Math.PI * 2);
    ctx.strokeStyle = 'rgba(14,165,233,0.3)';
    ctx.lineWidth = 2;
    ctx.stroke();

    // X labels (every other)
    ctx.fillStyle = colors.textLight;
    ctx.font = '10px Segoe UI, sans-serif';
    ctx.textAlign = 'center';
    LINE_LABELS.forEach(function (label, i) {
      if (i % 2 !== 0 && i !== LINE_LABELS.length - 1) return;
      ctx.fillText(label, points[i].x, h - 10);
    });
  }

  /* ============================================================
     Bar Chart
     ============================================================ */
  function drawBarChart() {
    const canvas = document.getElementById('barChart');
    if (!canvas) return;

    const { ctx, w, h } = setupCanvas(canvas);
    const colors = getThemeColors();
    const pad = { top: 16, right: 12, bottom: 32, left: 36 };
    const chartW = w - pad.left - pad.right;
    const chartH = h - pad.top - pad.bottom;

    const maxVal = Math.max.apply(null, BAR_DATA.map(function (d) { return d.value; })) * 1.1;

    ctx.clearRect(0, 0, w, h);

    // Grid
    ctx.strokeStyle = colors.grid;
    ctx.lineWidth = 1;
    for (let i = 0; i <= 3; i++) {
      const y = pad.top + (chartH / 3) * i;
      ctx.beginPath();
      ctx.moveTo(pad.left, y);
      ctx.lineTo(w - pad.right, y);
      ctx.stroke();
    }

    const barGap = 12;
    const barW = (chartW - barGap * (BAR_DATA.length + 1)) / BAR_DATA.length;

    BAR_DATA.forEach(function (item, i) {
      const barH = (item.value / maxVal) * chartH;
      const x = pad.left + barGap + (barW + barGap) * i;
      const y = pad.top + chartH - barH;

      // Bar with rounded top
      const radius = 6;
      ctx.fillStyle = item.color;
      ctx.beginPath();
      ctx.moveTo(x + radius, y);
      ctx.lineTo(x + barW - radius, y);
      ctx.quadraticCurveTo(x + barW, y, x + barW, y + radius);
      ctx.lineTo(x + barW, y + barH);
      ctx.lineTo(x, y + barH);
      ctx.lineTo(x, y + radius);
      ctx.quadraticCurveTo(x, y, x + radius, y);
      ctx.fill();

      // Value label
      ctx.fillStyle = colors.text;
      ctx.font = '600 11px Segoe UI, sans-serif';
      ctx.textAlign = 'center';
      ctx.fillText(item.value, x + barW / 2, y - 6);

      // Category label
      ctx.fillStyle = colors.textLight;
      ctx.font = '10px Segoe UI, sans-serif';
      ctx.fillText(item.label, x + barW / 2, h - 10);
    });
  }

  /* ============================================================
     Donut Chart
     ============================================================ */
  function drawDonutChart() {
    const canvas = document.getElementById('donutChart');
    const legend = document.getElementById('donutLegend');
    if (!canvas) return;

    const size = 160;
    const dpr = window.devicePixelRatio || 1;
    canvas.width = size * dpr;
    canvas.height = size * dpr;
    canvas.style.width = size + 'px';
    canvas.style.height = size + 'px';

    const ctx = canvas.getContext('2d');
    ctx.scale(dpr, dpr);

    const cx = size / 2;
    const cy = size / 2;
    const outerR = 68;
    const innerR = 46;
    const total = DONUT_DATA.reduce(function (s, d) { return s + d.value; }, 0);

    let startAngle = -Math.PI / 2;

    ctx.clearRect(0, 0, size, size);

    DONUT_DATA.forEach(function (item) {
      const slice = (item.value / total) * Math.PI * 2;
      ctx.beginPath();
      ctx.arc(cx, cy, outerR, startAngle, startAngle + slice);
      ctx.arc(cx, cy, innerR, startAngle + slice, startAngle, true);
      ctx.closePath();
      ctx.fillStyle = item.color;
      ctx.fill();
      startAngle += slice;
    });

    // Center text
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    ctx.fillStyle = isDark ? '#f1f5f9' : '#0f172a';
    ctx.font = '700 18px Segoe UI, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(total + '%', cx, cy - 6);
    ctx.fillStyle = isDark ? '#64748b' : '#94a3b8';
    ctx.font = '10px Segoe UI, sans-serif';
    ctx.fillText('Coverage', cx, cy + 12);

    // Legend
    if (legend) {
      legend.innerHTML = DONUT_DATA.map(function (item) {
        return (
          '<li><span class="dot" style="background:' + item.color + '"></span>' +
          item.label +
          '<strong>' + item.value + '%</strong></li>'
        );
      }).join('');
    }
  }

  /* ============================================================
     Redraw All Charts (resize / theme change)
     ============================================================ */
  function redrawCharts() {
    drawLineChart();
    drawBarChart();
    drawDonutChart();
  }

  let resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      if (document.querySelector('#section-dashboard.active')) {
        redrawCharts();
      }
    }, 150);
  });

  /* ============================================================
     Init
     ============================================================ */
  function init() {
    initTheme();
    renderTable();
    animateCounters();
    redrawCharts();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
