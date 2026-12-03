@csrf

<p>
    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="{{ old('titre', $jeu->titre) }}" maxlength="150" required>
    @error('titre') <span role="alert">{{ $message }}</span> @enderror
</p>
<p>
    <label for="editeur">Éditeur (facultatif)</label>
    <input type="text" id="editeur" name="editeur" value="{{ old('editeur', $jeu->editeur) }}" maxlength="100">
    @error('editeur') <span role="alert">{{ $message }}</span> @enderror
</p>
