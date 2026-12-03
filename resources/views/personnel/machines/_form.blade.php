{{-- Variables : $machine, $categories, $statuts, $jeux --}}
@csrf

<p>
    <label for="nom">Nom de la machine</label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $machine->nom) }}" maxlength="50" required>
    @error('nom') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="categorie_id">Catégorie</label>
    <select id="categorie_id" name="categorie_id" required>
        <option value="">Choisir une catégorie</option>
        @foreach ($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected(old('categorie_id', $machine->categorie_id) == $categorie->id)>{{ $categorie->libelle }}</option>
        @endforeach
    </select>
    @error('categorie_id') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="statut">Statut</label>
    <select id="statut" name="statut" required>
        @foreach ($statuts as $statut)
            <option value="{{ $statut->value }}" @selected(old('statut', $machine->statut->value) === $statut->value)>{{ $statut->libelle() }}</option>
        @endforeach
    </select>
    @error('statut') <span role="alert">{{ $message }}</span> @enderror
</p>
<fieldset>
    <legend>Jeux installés</legend>
    @php
        // après une erreur on reprend les cases saisies, sinon les jeux de la machine
        $coches = old('_token') ? old('jeux', []) : $machine->jeux->pluck('id')->all();
    @endphp
    @forelse ($jeux as $jeu)
        <label>
            <input type="checkbox" name="jeux[]" value="{{ $jeu->id }}" @checked(in_array($jeu->id, $coches))>
            {{ $jeu->titre }}
        </label>
    @empty
        <p>Aucun jeu enregistré.</p>
    @endforelse
    @error('jeux.*') <span role="alert">{{ $message }}</span> @enderror
</fieldset>
