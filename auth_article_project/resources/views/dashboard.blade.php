@include('layouts.header')

<h1>Dashboard</h1>
<a href="{{ url('/articles/create') }}">Créer un article</a>


<p>Bienvenue sur ton espace personnel {{ session('user')->name }}</p>
