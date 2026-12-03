{{-- Champs communs à la création et à la modification. Variable : $client --}}
@csrf

<p>
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $client->nom) }}" maxlength="100" required>
    @error('nom') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $client->prenom) }}" maxlength="100" required>
    @error('prenom') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="pseudo">Pseudo (facultatif)</label>
    <input type="text" id="pseudo" name="pseudo" value="{{ old('pseudo', $client->pseudo) }}" maxlength="50">
    @error('pseudo') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="email">Adresse e-mail</label>
    <input type="email" id="email" name="email" value="{{ old('email', $client->email) }}" maxlength="180" required>
    @error('email') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="password">{{ $client->exists ? 'Nouveau mot de passe (laisser vide pour ne pas le changer)' : 'Mot de passe' }}</label>
    <input type="password" id="password" name="password" autocomplete="new-password" @required(! $client->exists)>
    @error('password') <span role="alert">{{ $message }}</span> @enderror
</p>

@if ($client->exists)
    <p>
        {{-- le champ caché envoie 0 quand la case est décochée --}}
        <input type="hidden" name="actif" value="0">
        <label>
            <input type="checkbox" name="actif" value="1" @checked(old('actif', $client->actif))>
            Compte actif (décocher pour désactiver)
        </label>
    </p>
@endif
