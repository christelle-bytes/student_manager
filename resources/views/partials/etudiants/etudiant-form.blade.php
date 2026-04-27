<div class="form-row">
        <div class="form-group">
            <label for="nom">Nom</label>
            {{-- Ton champ nom est OK car il a un name --}}
            <input type="text" id="nom" placeholder="Ex: Dupont" name="nom" value="{{ old('nom', $etudiant->nom ?? null)}}">
            @error('nom') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="prenom">Prénom</label>
            {{-- AJOUT : name="prenom" --}}
            <input type="text" id="prenom" name="prenom" placeholder="Ex: Jean" value="{{ old('prenom', $etudiant->prenom ?? null)}}">
            @error('prenom') <div style="color:red">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="email">Email</label>
            {{-- AJOUT : name="email" --}}
            <input type="email" id="email" name="email" placeholder="jean@exemple.com" value="{{ old('email', $etudiant->email ?? null)}}">
            @error('email') <div style="color:red">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="telephone">Téléphone</label>
            {{-- AJOUT : name="telephone" (doit matcher ton controller) --}}
            <input type="tel" id="tel" name="telephone" placeholder="06 00 00 00 00" value="{{ old('telephone', $etudiant->telephone ?? null)}}">
            @error('telephone') <div style="color:red">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="date_naissance">Date de naissance</label>
            {{-- AJOUT : name="date_naissance" --}}
            <input type="date" id="naissance" name="date_naissance" value="{{ old('date_naissance', $etudiant->date_naissance ?? null)}}">
            @error('date_naissance') <div style="color:red">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="sexe">Sexe</label>
            <select name="sexe" id="sexe">
                <option value="">Sélectionner</option>
                <option value="M" {{ old('sexe', $etudiant->sexe ?? '') == 'M' ? 'selected' : '' }}>Masculin</option>
                <option value="F" {{ old('sexe', $etudiant->sexe ?? '') == 'F' ? 'selected' : '' }}>Féminin</option>
            </select>
            @error('sexe') <div style="color:red">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="filiere_id">Filière d'étude</label>
        {{-- CORRECTION : name="filiere_id" (doit être l'ID pour la DB) --}}
        <select name="filiere_id" id="filiere">
          <option value="">-- Choisir une filière --</option>
            @foreach($filieres as $filiere)
                <option value="{{ $filiere->id }}" {{ old('filiere_id', $etudiant->filiere_id ?? '') == $filiere->id ? 'selected' : '' }}>
                    {{ $filiere->nom }}
                </option>
            @endforeach
        </select>
        @error('filiere_id') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="submit-btn">Enregistrer l'étudiant</button>