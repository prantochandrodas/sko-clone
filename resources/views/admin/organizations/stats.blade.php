<section class="design-stats organization-stats">
    @foreach(['Total'=>'all','Active'=>'active','Pending'=>'pending','Suspended'=>'suspended','Inactive'=>'inactive','Archived'=>'archived'] as $label=>$key)
        <article class="design-stat stat-{{ $loop->index % 5 }}">
            <i class="fa-solid {{ ['all'=>'fa-people-group','active'=>'fa-circle-check','pending'=>'fa-hourglass-half','suspended'=>'fa-circle-pause','inactive'=>'fa-circle-xmark','archived'=>'fa-box-archive'][$key] }}"></i>
            <div><h3>{{ ui($label) }}</h3><strong>{{ system_number($key === 'all' ? $counts->sum() : ($counts[$key] ?? 0)) }}</strong></div>
        </article>
    @endforeach
</section>
