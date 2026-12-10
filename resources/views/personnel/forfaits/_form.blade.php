{{-- Variables : $forfait, $categories --}}
@csrf

<p>
    <label for="nom">Nom du forfait</label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $forfait->nom) }}" maxlength="100" required>
    @error('nom') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="duree_minutes">Durée (en minutes)</label>
    <input type="number" id="duree_minutes" name="duree_minutes" value="{{ old('duree_minutes', $forfait->duree_minutes) }}" min="1" max="1440" required>
    @error('duree_minutes') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="prix">Prix (en euros)</label>
    <input type="number" id="prix" name="prix" value="{{ old('prix', $forfait->prix) }}" min="0" max="9999.99" step="0.01" required>
    @error('prix') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="categorie_id">Catégorie de machine</label>
    <select id="categorie_id" name="categorie_id" required>
        <option value="">Choisir une catégorie</option>
        @foreach ($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected(old('categorie_id', $forfait->categorie_id) == $categorie->id)>{{ $categorie->libelle }}</option>
        @endforeach
    </select>
    @error('categorie_id') <span role="alert">{{ $message }}</span> @enderror
</p>

@if ($forfait->exists)
    <p>
        <input type="hidden" name="actif" value="0">
        <label>
            <input type="checkbox" name="actif" value="1" @checked(old('actif', $forfait->actif))>
            Forfait actif (décocher pour ne plus le proposer)
        </label>
    </p>
@endif
