<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Event Planner</title>
<link rel="icon" href="{{ asset('logo.svg') }}">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap">
<style>
:root{--p:#7c3aed;--g:linear-gradient(135deg,#7c3aed,#ec4899);--ink:#1e1b4b;--mut:#6b6b8a}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;color:var(--ink);font:16px/1.6 Inter,system-ui,sans-serif;background:radial-gradient(at 0 0,#ddd6fe,transparent 50%),radial-gradient(at 100% 20%,#fbcfe8,transparent 45%),radial-gradient(at 50% 100%,#bae6fd,transparent 55%),#f5f3ff;background-attachment:fixed}
a{color:var(--p);text-decoration:none}
header{position:sticky;top:0;z-index:5;background:#ffffffd9;backdrop-filter:blur(12px);border-bottom:1px solid #e9e5ff}
nav{max-width:1100px;margin:auto;padding:.7rem 1.25rem;display:flex;gap:1.25rem;align-items:center;flex-wrap:wrap}
nav a{color:var(--mut);font-weight:600}
nav a.on,nav a:hover{color:var(--p)}
nav .brand{margin-right:auto;display:flex;gap:.6rem;align-items:center;color:var(--ink);font-size:1.25rem;font-weight:800}
nav form{margin:0}
main{max-width:1100px;margin:auto;padding:2rem 1.25rem}
h1{line-height:1.2;margin:0 0 1rem}
input,select,textarea{display:block;width:100%;margin:.3rem 0 1rem;padding:.7rem .9rem;border:1px solid #ddd6fe;border-radius:10px;font:inherit;background:#fff}
input:focus,select:focus,textarea:focus{outline:3px solid #ddd6fe;border-color:var(--p)}
label{font-weight:600;font-size:.9rem}
button,.btn{display:inline-block;background:var(--g);color:#fff!important;border:0;border-radius:10px;padding:.65rem 1.3rem;font:600 .95rem Inter,system-ui,sans-serif;cursor:pointer;text-align:center}
button:hover,.btn:hover{filter:brightness(1.1)}
form[data-confirm] button{background:#dc2626}
main>form,.card,.panel{background:#fff;border-radius:18px;padding:1.5rem;box-shadow:0 10px 30px #4c1d9518}
.card{margin:1rem 0}
.panel{max-width:460px;margin:auto}
.panel button{width:100%}
.wide{max-width:720px}
.hero{background:linear-gradient(120deg,#1e1b4b,#6d28d9 60%,#db2777);color:#fff;border-radius:24px;padding:3.5rem 2rem;margin-bottom:2rem}
.hero h1{font-size:2.4rem;font-weight:800}
.hero p{opacity:.9;max-width:34rem}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.5rem;margin-bottom:1.5rem}
.grid .card{margin:0;padding:0;overflow:hidden;display:flex;flex-direction:column;transition:transform .2s}
.grid .card:hover{transform:translateY(-5px)}
.body{padding:1.2rem;display:flex;flex-direction:column;gap:.4rem;flex:1}
.body h3{margin:0}
.body .btn{margin-top:auto}
.cover{display:block;width:100%;height:190px;object-fit:cover;background:var(--g)}
.cover.big{height:340px;border-radius:14px;margin-bottom:1.25rem}
.badge{align-self:flex-start;display:inline-block;background:#ede9fe;color:#6d28d9;border-radius:99px;padding:.15rem .75rem;font-size:.8rem;font-weight:600}
.mut{color:var(--mut)}
.ok,.err{padding:.75rem 1rem;border-radius:10px;background:#dcfce7;color:#166534}
.err{background:#fee2e2;color:#991b1b}
</style>
</head>
<body>
<header><nav>
<a class="brand" href="{{ route('events.index') }}"><img src="{{ asset('logo.svg') }}" width="38" height="38" alt="">Event Planner</a>
<a @class(['on' => request()->routeIs('events.index')]) href="{{ route('events.index') }}">Événements</a>
@auth
 <a @class(['on' => request()->routeIs('mine')]) href="{{ route('mine') }}">Mes inscriptions</a>
 @if(auth()->user()->isAdmin())
  <a @class(['on' => request()->routeIs('events.create')]) href="{{ route('events.create') }}">+ Nouvel événement</a>
  <a @class(['on' => request()->routeIs('categories.index')]) href="{{ route('categories.index') }}">Catégories</a>
 @endif
 <form method="post" action="{{ route('logout') }}">@csrf<button>Déconnexion</button></form>
@else
 <a @class(['on' => request()->routeIs('login')]) href="{{ route('login') }}">Connexion</a>
 <a class="btn" href="{{ route('register') }}">Inscription</a>
@endauth
</nav></header>
<main>
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
@yield('content')
</main>
<script>document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault()}))</script>
</body>
</html>
