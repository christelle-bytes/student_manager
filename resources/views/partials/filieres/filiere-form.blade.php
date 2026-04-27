<div class="form-row">
    <div class="form-group">
         <label for="nom">Nom</label>
        <input type="text"
         placehoder="Ex:Marketing" 
         name="nom" 
         value="{{ old('nom' , $filiere->nom ?? null)}}">
         @error('nom')  <div style="color:red">{{ $message }}</div> @enderror

    </div>

</div>

 <button type="submit" class="submit-btn">Enregistrer la filiere</button>