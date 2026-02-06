@include('layouts.header')

<h1>Créer un article</h1>

@if($errors->any())
    <ul style="color:red">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ url('/articles/store') }}" method="POST">
    @csrf

    <label>Titre :</label><br>
    <input type="text" name="title"><br><br>

    <label>Contenu :</label><br>
    <textarea name="content"></textarea><br><br>

    <button type="submit">Créer</button>
</form>
