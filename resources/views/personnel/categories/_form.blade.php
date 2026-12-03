@csrf

<p>
    <label for="libelle">Libellé</label>
    <input type="text" id="libelle" name="libelle" value="{{ old('libelle', $categorie->libelle) }}" maxlength="100" required>
    @error('libelle') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="description">Description (facultatif)</label>
    <textarea id="description" name="description" maxlength="2000">{{ old('description', $categorie->description) }}</textarea>
    @error('description') <span role="alert">{{ $message }}</span> @enderror
</p>
