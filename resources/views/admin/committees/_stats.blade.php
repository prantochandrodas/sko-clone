<div class="cm-stats-grid">
    <a class="cm-stat-card cm-stat-blue" href="{{ route('admin.committees.index') }}">
        <i class="fa-solid fa-users"></i>
        <div>
            <h3>মোট কমিটি</h3>
            <strong>{{ system_number($stats['total'] ?? 0) }} টি</strong>
        </div>
    </a>
    <a class="cm-stat-card cm-stat-green" href="{{ route('admin.committees.index', ['committee_status' => 'current']) }}">
        <i class="fa-regular fa-circle-check"></i>
        <div>
            <h3>বর্তমান কমিটি</h3>
            <strong>{{ system_number($stats['current'] ?? 0) }} টি</strong>
        </div>
    </a>
    <a class="cm-stat-card cm-stat-slate" href="{{ route('admin.committees.index', ['committee_status' => 'former']) }}">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <div>
            <h3>সাবেক কমিটি</h3>
            <strong>{{ system_number($stats['former'] ?? 0) }} টি</strong>
        </div>
    </a>
    <a class="cm-stat-card cm-stat-orange" href="{{ route('admin.committees.index', ['committee_status' => 'expired']) }}">
        <i class="fa-solid fa-hourglass-end"></i>
        <div>
            <h3>মেয়াদোত্তীর্ণ কমিটি</h3>
            <strong>{{ system_number($stats['expired'] ?? 0) }} টি</strong>
        </div>
    </a>
    <a class="cm-stat-card cm-stat-purple" href="{{ route('admin.committees.approvals', ['approval_status' => 'pending']) }}">
        <i class="fa-regular fa-circle-check"></i>
        <div>
            <h3>অনুমোদনের অপেক্ষায়</h3>
            <strong>{{ system_number($stats['pending_approval'] ?? 0) }} টি</strong>
        </div>
    </a>
</div>
