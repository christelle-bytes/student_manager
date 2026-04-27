<div class="form-row">
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text"  placeholder="Ex: Chimie" name="nom" value="{{ old('nom', $cours->nom ?? null)}}">
            @error('nom') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="description">description</label>
            <input type="text"  name="description" placeholder="Ex: description?" value="{{ old('description', $cours->descrption ?? null)}}">
            @error('description') <div style="color:red">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="filiere_id">Filière d'étude</label>
        {{-- CORRECTION : name="filiere_id" (doit être l'ID pour la DB) --}}
        <select name="filiere_id" id="filiere">
          <option value="">-- Choisir une filière --</option>
            @foreach($filieres as $filiere)
                <option value="{{ $filiere->id }}" {{ old('filiere_id', $cours->filiere_id ?? '') == $filiere->id ? 'selected' : '' }}>
                    {{ $filiere->nom }}
                </option>
            @endforeach
        </select>
        @error('filiere_id') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="submit-btn">Enregistrer un cours</button>