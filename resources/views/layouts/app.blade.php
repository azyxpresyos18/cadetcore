@php
  $role = $role ?? trim($__env->yieldContent('role', 'adjutant'));
  $labels = ['adjutant'=>'Corps Adjutant','corps_s1'=>'Corps S1 Personnel Officer','battalion_s1'=>'Battalion S1 Officer','platoon_leader'=>'Platoon Leader','cadet'=>'Cadet'];
  $prefixes = ['adjutant'=>'adjutant','corps_s1'=>'corps','battalion_s1'=>'battalion','platoon_leader'=>'platoon','cadet'=>'cadet'];
  $pages = ['dashboard'=>'Dashboard','schedule'=>'Training Schedule','merits'=>'Merit / Demerit','cadets'=>'Cadet Records','officers'=>'Officers','attendance'=>'Attendance','reports'=>'Reports','yearly'=>'Yearly Update'];
  $staff = ['dashboard','schedule','merits','cadets','attendance','reports'];
  $corps = ['dashboard','schedule','merits','cadets','officers','attendance','reports'];
  $sets = ['adjutant'=>array_merge($corps, ['yearly']),'corps_s1'=>$corps,'battalion_s1'=>$staff,'platoon_leader'=>['dashboard','schedule','attendance','merits'],'cadet'=>['attendance','schedule','merits']];
  $roleLabel = $labels[$role]; $name = session('display_name') ?? $labels[$role]; $prefix = $prefixes[$role];
  // One outline icon per page (24x24, stroke = currentColor so it follows the link colour).
  $icons = [
    'dashboard'  => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
    'schedule'   => '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
    'merits'     => '<path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
    'cadets'     => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
    'officers'   => '<path d="M12 2l8 3v6c0 5-3.4 9.3-8 11-4.6-1.7-8-6-8-11V5z"/><path d="M9 12l2 2 4-4"/>',
    'attendance' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3h6v3H9z"/><path d="M9 13l2 2 4-4"/>',
    'reports'    => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    'yearly'     => '<path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5M3 21v-5h5"/>',
  ];
  $nav = [];
  foreach ($sets[$role] as $pg) { $nav[] = [$prefix.'.'.$pg, ($role === 'cadet' && $pg === 'merits') ? 'Merit & Demerit' : $pages[$pg], $icons[$pg]]; }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>CadetCore - @yield('title')</title>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Outfit:wght@400;600&family=Space+Mono&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/cadetcore.css') }}">
</head>
<body>
<div class="shell">
  <aside class="sidebar">
    <div class="brand">
      <img src="{{ asset('images/logo.png') }}" alt="" onerror="this.style.display='none'">
      <span class="brand-name">CADETCORE</span>
    </div>
    <div class="who"><small>Logged in as</small><strong>{{ $name }}</strong><small>{{ $roleLabel }}</small></div>
    <nav class="nav">
      @foreach ($nav as [$route, $label, $icon])
        <a href="{{ route($route) }}" title="{{ $label }}" class="{{ request()->routeIs($route) || ($route === 'adjutant.yearly' && request()->routeIs('adjutant.years')) ? 'active' : '' }}">
          <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg><span class="lbl">{{ $label }}</span>
        </a>
      @endforeach
    </nav>
    <form class="signout" method="POST" action="{{ route('logout') }}">@csrf<button type="submit" title="Sign Out"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg><span class="lbl">Sign Out</span></button></form>
  </aside>
  <main class="main">
    <div class="topbar">
      <div><h1>@yield('heading')</h1><p>@yield('subtitle')</p></div>
      <div>@yield('actions')</div>
    </div>
    @yield('content')
  </main>
</div>
<script>
// Small helper used by every page that talks to the backend. Throws an Error with the server's message on failure.
window.api = async (method, url, body) => {
  const res = await fetch(url, {
    method,
    headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
    body: body === undefined ? undefined : JSON.stringify(body),
  });
  let data = {};
  try { data = await res.json(); } catch (e) {}
  if (!res.ok) {
    const first = data.errors ? Object.values(data.errors).flat()[0] : null;
    throw new Error(first || data.message || 'Something went wrong. Please try again.');
  }
  return data;
};
</script>
@stack('scripts')
</body>
</html>
