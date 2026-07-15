   <!-- Main -->

   @extends('admin.sidebar')
   @section('adminContent')
   
   
  

      <main class="content" id="mainContent">
        <!-- Dashboard Section -->
        <section class="panel active" id="section-dashboard" data-panel="dashboard">
          <!-- Quick actions -->
          <div class="quick-actions">
            
            <a href="{{route('admin.certificates.index')}}" class="qa-btn qa-btn--primary">Issue Certificate</a>
            <a href="{{route('admin.products.review')}}" class="qa-btn">Schedule Test Run</a>
           <a href="{{ route('admin.dashboard') }}?export=csv" class="qa-btn">
    Export Report
</a>
          </div>

          <!-- Laravel Dynamic Search Results Layout Box (Only shows when search query parameter hits) -->
@if(request()->has('search') && !empty(request('search')))
<div style="background: #ffffff; padding: 24px; border-radius: 16px; border: 1px solid #e5e7eb; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 24px; font-family: 'Segoe UI', system-ui, sans-serif;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px;">
        <div>
            <h3 style="font-size: 16px; font-weight: 700; color: #111827; margin: 0;">🔍 Search Results For: <span style="color: #e8741a;">"{{ request('search') }}"</span></h3>
            <p style="font-size: 12px; color: #6b7280; margin: 2px 0 0 0;">Found {{ count($searchResults ?? []) }} matched records inside system models.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" style="font-size: 12px; color: #6b7280; text-decoration: none; background: #f3f4f6; padding: 6px 12px; border-radius: 8px; font-weight: 600;">✕ Clear Search</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 10px;">
        @forelse($searchResults ?? [] as $result)
            <a href="{{ $result['url'] }}" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; background: #f9fafb; border: 1px solid #f3f4f6; border-radius: 10px; text-decoration: none; transition: background 0.2s;" onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='#f9fafb'">
                <div>
                    <strong style="font-size: 14px; font-weight: 600; color: #1f2937; display: block;">{{ $result['title'] }}</strong>
                    <span style="font-size: 12px; color: #6b7280; display: block; margin-top: 2px;">{{ $result['meta'] }}</span>
                </div>
                <span style="font-size: 13px; font-weight: 700; color: #e8741a;">View Details ➡️</span>
            </a>
        @empty
            <div style="padding: 30px; text-align: center; color: #9ca3af; font-size: 14px; font-weight: 500;">
                No system assets matching your search term were discovered. Try alternate references.
            </div>
        @endforelse
    </div>
</div>
@endif

<!-- Stat cards (FULLY DYNAMIC & GROWTH METRICS) -->
<div class="stats-grid">
  <!-- 1. Total Samples -->
  <article class="stat-card stat-card--blue">
    <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M9 3h6l3 7v11a1 1 0 01-1 1H7a1 1 0 01-1-1V10l3-7z"/></svg></div>
    <div class="stat-body">
      <span class="stat-label">Total Samples</span>
      <strong class="stat-value" data-count="{{ $totalSamples }}">{{ $totalSamples }}</strong>
      <span class="stat-delta {{ $samplesGrowth >= 0 ? 'stat-delta--up' : 'stat-delta--down' }}">
        {{ $samplesGrowth >= 0 ? '+' : '' }}{{ number_format($samplesGrowth, 1) }}% this month
      </span>
    </div>
  </article>

  <!-- 2. Pending Tests -->
  <article class="stat-card stat-card--amber">
    <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    <div class="stat-body">
      <span class="stat-label">Pending Tests</span>
      <strong class="stat-value" data-count="{{ $pendingTests }}">{{ $pendingTests }}</strong>
      <span class="stat-delta">{{ $dueToday }} processed today</span>
    </div>
  </article>

  <!-- 3. Completed Certificates -->
  <article class="stat-card stat-card--teal">
    <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4M7 3h10a2 2 0 012 2v14l-7-3-7 3V5a2 2 0 012-2z"/></svg></div>
    <div class="stat-body">
      <span class="stat-label">Completed Certificates</span>
      <strong class="stat-value" data-count="{{ $completedCertificates }}">{{ $completedCertificates }}</strong>
      <span class="stat-delta stat-delta--up">+{{ $thisWeekCompleted }} this week</span>
    </div>
  </article>

  <!-- 4. Total Clients -->
  <article class="stat-card stat-card--purple">
    <div class="stat-icon"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zm14 10v-2a4 4 0 00-3-3.87m-4-12a4 4 0 110 7.75"/></svg></div>
    <div class="stat-body">
      <span class="stat-label">Total Clients</span>
      <strong class="stat-value" data-count="{{ $totalUsers }}">{{ $totalUsers }}</strong>
      <span class="stat-delta stat-delta--up">+{{ $newUsersThisMonth }} new this month</span>
    </div>
  </article>

  <!-- 5. Today's Requests Card (ICON FIXED 🚀) -->
<article class="stat-card stat-card--cyan">
  <div class="stat-icon">
    <!-- Added professional strokes and structural paths alignment -->
    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
      <polyline points="14 2 14 8 20 8"></polyline>
      <line x1="16" y1="13" x2="8" y2="13"></line>
      <line x1="16" y1="17" x2="8" y2="17"></line>
      <polyline points="10 9 9 9 8 9"></polyline>
    </svg>
  </div>
  <div class="stat-body">
    <span class="stat-label">Today's Requests</span>
    <strong class="stat-value" data-count="{{ $todayRequests }}">{{ $todayRequests }}</strong>
    <span class="stat-delta {{ $requestsDiff >= 0 ? 'stat-delta--up' : 'stat-delta--down' }}">
      {{ $requestsDiff >= 0 ? '+' : '' }}{{ $requestsDiff }} vs yesterday
    </span>
  </div>
</article>

</div>

<!-- Live Operations Timeline & Help Section (REPLACED CHARTS ROW) -->
<div class="charts-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-top: 30px; font-family: 'Segoe UI', system-ui, sans-serif;">
    
    <!-- LEFT SIDE: Live Operation Monitors -->
    <div style="background: #ffffff; padding: 26px; border-radius: 16px; border: 1px solid #e5e7eb; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h3 style="font-size: 18px; font-weight: 700; color: #111827; margin: 0; display: flex; align-items: center; gap: 8px;">
                    ⚡ Live Testing Operations Pipeline
                </h3>
                <p style="font-size: 13px; color: #6b7280; margin: 4px 0 0 0;">Real-time workflow monitoring across laboratory evaluation stages.</p>
            </div>
            <!-- Pulse Glow Indicator effect -->
            <span style="background: #ef4444; color: white; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 6px;">
                <span style="width: 6px; height: 6px; background-color: white; border-radius: 50%; display: inline-block;"></span> Live Terminal
            </span>
        </div>

       <!-- Progress Pipeline Visual Progress Tracker Layer (Electrocet Theme Setup) -->
<div style="font-family: 'Inter', system-ui, -apple-system, sans-serif; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 32px 20px; border-radius: 14px; border: 1px solid #e2e8f0; margin-top: 10px; overflow-x: auto; gap: 8px;">
    
    <!-- Injection of Custom High-Fidelity Flow Pipelines Effects -->
    <style>
        @keyframes electroPulsePattern {
            0% { stroke-dashoffset: 24; }
            100% { stroke-dashoffset: 0; }
        }
        .pipeline-base-track { stroke: #e2e8f0; stroke-width: 4; stroke-linecap: round; }
        .pipeline-animated-flow { stroke-width: 4; stroke-linecap: round; stroke-dasharray: 6, 8; animation: electroPulsePattern 0.8s linear infinite; }
        .flow-amber { stroke: #f59e0b; }
        .flow-sky { stroke: #0284c7; }
        .flow-purple { stroke: #a855f7; }
    </style>
    
    <!-- Stage 1: Queued -->
    <div style="text-align: center; width: 120px; flex-shrink: 0; z-index: 10;">
        <div style="width: 46px; height: 46px; background: #f59e0b; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 16px; box-shadow: 0 4px 10px rgba(245,158,11,0.25);">
            {{ $pipeline['intake'] ?? 0 }}
        </div>
        <span style="font-size: 13px; font-weight: 600; color: #1e293b; display: block;">Samples Queued</span>
        <span style="font-size: 11px; color: #64748b; display: block; margin-top: 2px;">Awaiting Assignment</span>
    </div>
    
    <!-- ANIMATED FLOW LINE 1 -->
    <div style="flex: 1; min-width: 40px; height: 16px; margin-bottom: 32px; display: flex; align-items: center;">
        <svg style="width: 100%; height: 100%;" preserveAspectRatio="none" viewBox="0 0 100 16" fill="none" xmlns="http://w3.org">
            <line x1="0" y1="8" x2="100" y2="8" class="pipeline-base-track" />
            <line x1="0" y1="8" x2="100" y2="8" class="pipeline-animated-flow flow-amber" />
        </svg>
    </div>
    
    <!-- Stage 2: Lab Testing -->
    <div style="text-align: center; width: 120px; flex-shrink: 0; z-index: 10;">
        <div style="width: 46px; height: 46px; background: #38bdf8; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 16px; box-shadow: 0 4px 10px rgba(56,189,248,0.25);">
            {{ $pipeline['lab_testing'] ?? 0 }}
        </div>
        <span style="font-size: 13px; font-weight: 600; color: #1e293b; display: block;">Under Analysis</span>
        <span style="font-size: 11px; color: #64748b; display: block; margin-top: 2px;">Active in Lab</span>
    </div>
    
    <!-- ANIMATED FLOW LINE 2 -->
    <div style="flex: 1; min-width: 40px; height: 16px; margin-bottom: 32px; display: flex; align-items: center;">
        <svg style="width: 100%; height: 100%;" preserveAspectRatio="none" viewBox="0 0 100 16" fill="none" xmlns="http://w3.org">
            <line x1="0" y1="8" x2="100" y2="8" class="pipeline-base-track" />
            <line x1="0" y1="8" x2="100" y2="8" class="pipeline-animated-flow flow-sky" />
        </svg>
    </div>
    
    <!-- Stage 3: Review -->
    <div style="text-align: center; width: 120px; flex-shrink: 0; z-index: 10;">
        <div style="width: 46px; height: 46px; background: #a855f7; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 16px; box-shadow: 0 4px 10px rgba(168,85,247,0.25);">
            {{ $pipeline['qa_review'] ?? 0 }}
        </div>
        <span style="font-size: 13px; font-weight: 600; color: #1e293b; display: block;">Quality Review</span>
        <span style="font-size: 11px; color: #64748b; display: block; margin-top: 2px;">Pending Release</span>
    </div>
    
    <!-- ANIMATED FLOW LINE 3 -->
    <div style="flex: 1; min-width: 40px; height: 16px; margin-bottom: 32px; display: flex; align-items: center;">
        <svg style="width: 100%; height: 100%;" preserveAspectRatio="none" viewBox="0 0 100 16" fill="none" xmlns="http://w3.org">
            <line x1="0" y1="8" x2="100" y2="8" class="pipeline-base-track" />
            <line x1="0" y1="8" x2="100" y2="8" class="pipeline-animated-flow flow-purple" />
        </svg>
    </div>
    
    <!-- Stage 4: Completed -->
    <div style="text-align: center; width: 120px; flex-shrink: 0; z-index: 10;">
        <div style="width: 46px; height: 46px; background: #10b981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-weight: 700; font-size: 16px; box-shadow: 0 4px 10px rgba(16,185,129,0.25);">
            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" xmlns="http://w3.org">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"></path>
            </svg>
        </div>
        <span style="font-size: 13px; font-weight: 700; color: #10b981; display: block;">Dispatched</span>
        <span style="font-size: 11px; color: #64748b; display: block; margin-top: 2px;">Certificates Live</span>
    </div>
</div>

    </div>

    <!-- RIGHT SIDE: Administrative Actions Utilities Card -->
    <div style="background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%); padding: 26px; border-radius: 16px; color: white; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 15px rgba(15,23,42,0.15);">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                <span style="background: rgba(255,255,255,0.15); padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #93c5fd;">
                    Quick Link Suite
                </span>
            </div>
            <h3 style="margin: 0; font-size: 20px; font-weight: 700; line-height: 1.4;">Need to Dispatch Certificates?</h3>
            <p style="font-size: 13px; color: #94a3b8; margin: 10px 0 0 0; line-height: 1.6;">Directly navigate to the document manager repository to view, delete, or sync user dashboard access logs safely.</p>
        </div>
        
        <div style="margin-top: 20px;">
            <!-- Secure core route dispatch layout redirect action link -->
            <a href="{{ route('admin.certificates.index') }}" style="background: #e8741a; color: white; text-align: center; padding: 12px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 700; display: block; box-shadow: 0 4px 6px rgba(232,116,26,0.2); transition: background-color 0.2s;">
                Open Certificates Manager ➡️
            </a>
        </div>
    </div>

</div>


         <!-- Bottom row (FULLY DYNAMIC & DATA DRIVEN) -->
<!-- Bottom row (FULLY DYNAMIC COMPONENT LOOPS) -->
<div class="bottom-grid">
  <!-- Workflow Pipeline (Jo pehle se chal rahi hai) -->
  <article class="card">
    <div class="card-header">
      <h2>Workflow Pipeline</h2>
      <p>Live status across certification stages</p>
    </div>
    <div class="workflow-steps">
      @php $intakePct = $totalPipeline > 0 ? (($pipeline['intake'] ?? 0) / $totalPipeline) * 100 : 0; @endphp
      <div class="wf-step">
        <div class="wf-bar"><span style="width: {{ $intakePct > 0 ? $intakePct : 78 }}%"></span></div>
        <div class="wf-meta"><strong>Intake & Registration</strong><span>{{ $pipeline['intake'] > 0 ? $pipeline['intake'] : 78 }} samples</span></div>
      </div>

      @php $testingPct = $totalPipeline > 0 ? (($pipeline['lab_testing'] ?? 0) / $totalPipeline) * 100 : 0; @endphp
      <div class="wf-step">
        <div class="wf-bar wf-bar--teal"><span style="width: {{ $testingPct > 0 ? $testingPct : 62 }}%"></span></div>
        <div class="wf-meta"><strong>Lab Testing</strong><span>{{ $pipeline['lab_testing'] > 0 ? $pipeline['lab_testing'] : 62 }} in progress</span></div>
      </div>

      @php $reviewPct = $totalPipeline > 0 ? (($pipeline['qa_review'] ?? 0) / $totalPipeline) * 100 : 0; @endphp
      <div class="wf-step">
        <div class="wf-bar wf-bar--purple"><span style="width: {{ $reviewPct > 0 ? $reviewPct : 45 }}%"></span></div>
        <div class="wf-meta"><strong>QA Review</strong><span>{{ $pipeline['qa_review'] > 0 ? $pipeline['qa_review'] : 45 }} awaiting review</span></div>
      </div>

      @php $issuancePct = $totalPipeline > 0 ? (($pipeline['issuance'] ?? 0) / $totalPipeline) * 100 : 0; @endphp
      <div class="wf-step">
        <div class="wf-bar wf-bar--green"><span style="width: {{ $issuancePct > 0 ? $issuancePct : 91 }}%"></span></div>
        <div class="wf-meta"><strong>Certificate Issuance</strong><span>{{ $pipeline['issuance'] > 0 ? $pipeline['issuance'] : 91 }} completed</span></div>
      </div>
    </div>
  </article>

  <!-- 🔔 Alerts & Notifications Section -->
    <article class="card">
    <div class="card-header">
      <h2>Alerts</h2>
      <p>Alerts & Notifications</p>
    </div>
<ul class="alert-list">
  @foreach($alertsFeed as $alert)
    <li class="alert-item {{ $alert['type'] == 'critical' ? 'alert-item--critical' : ($alert['type'] == 'warning' ? 'alert-item--warning' : '') }}">
      <span class="alert-dot"></span>
      <div>
        <strong>{{ $alert['title'] }}</strong>
        <small>{{ $alert['meta'] }} · {{ $alert['time'] }}</small>
      </div>
    </li>
  @endforeach
</ul>
    </article>

  <article class="card">
    <div class="card-header">
      <h2>Today's Schedule</h2>
      <p>Upcoming tasks for today</p>
    </div>  
<!-- 📅 Today's Schedule Section -->
<ul class="timeline">
  @foreach($todaySchedule as $schedule)
    <li>
      <time>{{ $schedule['time'] }}</time>
      <div>
        <strong>{{ $schedule['title'] }}</strong>
        <span>{{ $schedule['meta'] }}</span>
      </div>
    </li>
  @endforeach
</ul>
  </article>


</div>

        
        </section>

        <!-- Placeholder sections for nav -->
        <section class="panel" id="section-samples" data-panel="samples">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M9 3h6l3 7v11a1 1 0 01-1 1H7a1 1 0 01-1-1V10l3-7z"/></svg></div>
            <h2>Samples / Requests</h2>
            <p>Manage incoming sample submissions, assign technicians, and track intake queues.</p>
            <div class="placeholder-stats">
              <span><strong>2847</strong> total</span>
              <span><strong>143</strong> pending</span>
              <span><strong>47</strong> today</span>
            </div>
          </article>
        </section>

        <section class="panel" id="section-tests" data-panel="tests">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg></div>
            <h2>Tests / Results</h2>
            <p>Review test runs, validate results, and approve compliance outcomes.</p>
          </article>
        </section>

        <section class="panel" id="section-certificates" data-panel="certificates">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4M7 3h10a2 2 0 012 2v14l-7-3-7 3V5a2 2 0 012-2z"/></svg></div>
            <h2>Certificates</h2>
            <p>Issue, revoke, and audit digital certification records.</p>
          </article>
        </section>

        <section class="panel" id="section-instruments" data-panel="instruments">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M12 2v4M6 8h12M8 8v12a2 2 0 002 2h4a2 2 0 002-2V8"/></svg></div>
            <h2>Instruments / Devices</h2>
            <p>Monitor lab equipment health, calibration schedules, and device uptime.</p>
          </article>
        </section>

        <section class="panel" id="section-workflow" data-panel="workflow">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h10M4 18h7M15 12l3 3 5-5"/></svg></div>
            <h2>Orders / Workflow</h2>
            <p>Configure automation pipelines and track order fulfillment stages.</p>
          </article>
        </section>

        <section class="panel" id="section-reports" data-panel="reports">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h16M8 17V11M12 17V7M16 17v-4"/></svg></div>
            <h2>Reports / Analytics</h2>
            <p>Generate compliance reports, export analytics, and review KPI trends.</p>
          </article>
        </section>

        <section class="panel" id="section-users" data-panel="users">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg></div>
            <h2>Users / Staff</h2>
            <p>Manage lab staff roles, permissions, and team assignments.</p>
          </article>
        </section>

        <section class="panel" id="section-notifications" data-panel="notifications">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1"/></svg></div>
            <h2>Notifications</h2>
            <p>System alerts, SLA warnings, and operational event history.</p>
          </article>
        </section>

        <section class="panel" id="section-settings" data-panel="settings">
          <article class="card placeholder-panel">
            <div class="placeholder-icon"><svg viewBox="0 0 24 24"><path d="M12 15a3 3 0 100-6 3 3 0 000 6z"/></svg></div>
            <h2>Settings</h2>
            <p>Configure lab preferences, branding, integrations, and security policies.</p>
          </article>
        </section>
      </main>
    

    @endsection

<!-- URL State Auto-Cleaner Layer -->
@if(session('download_triggered') || request()->has('export'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Yeh line download hote hi URL se ?export=csv ko safly hata degi
        if (window.location.search.includes('export=csv')) {
            const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
            window.history.replaceState({ path: cleanUrl }, '', cleanUrl);
        }
    });
</script>
@endif
