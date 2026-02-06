<header>
    <h2>Mon site Laravel</h2>

    @if(session()->has('user'))
        <p>Bienvenue {{ session('user')->name }}</p>

        <a href="{{ url('/dashboard') }}">Dashboard</a>
        <a href="{{ url('/logout') }}">Déconnexion</a>
    @else
        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Mot de passe">

            <button type="submit">Connexion</button>
        </form>
    @endif

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <hr>
</header>
