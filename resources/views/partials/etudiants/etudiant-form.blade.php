    <div class="form-row">
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" placeholder="Ex: Dupont" name="nom" value="{{ old('nom',  isset($etudiant->nom) ? $etudiant->nom : null)}}">
            @error('nom')
            <div>{{ $message }}</div>
            @enderror
        </div>


        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" placeholder="Ex: Jean">
            @error('prenom')
            <div>{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" placeholder="jean@exemple.com">
            @error('email')
            <div>{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="tel">Téléphone</label>
            <input type="tel" id="tel" placeholder="06 00 00 00 00">
            @error('tel')
            <div>{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="naissance">Date de naissance</label>
            <input type="date" id="naissance">
            @error('date')
            <div>{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="sexe">Sexe</label>
            <select name="sexe" id="sexe">
                <option value="">Sélectionner</option>
                <option value="M">Masculin</option>
                <option value="F">Féminin</option>
            </select>
            @error('sexe')
            <div>{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="filiere">Filière d'étude</label>
        <select name="filiere" id="filiere">
            <option value=""></option>
        </select>
    </div>

    <button type="submit" class="submit-btn">Enregistrer l'étudiant</button>