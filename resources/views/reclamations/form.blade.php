<label>Titre <span class="required">*</span><input name="titre" required maxlength="255" value="{{ old('titre',$reclamation->titre ?? '') }}"></label>
<div class="row"><label>Type de réclamation <span class="required">*</span>
<select name="type" required>
    <option value="">Choisir</option>
    @foreach($categories as $c)
        <optgroup label="{{ $c->nom }}">
            @foreach(\App\Models\Categorie::TYPES[$c->nom] ?? [] as $type)
                <option value="{{ $type }}" @selected(old('type', $reclamation->type ?? '') === $type)>{{ $type }}</option>
            @endforeach
        </optgroup>
    @endforeach
</select></label><label>Priorité <span class="required">*</span><select name="priorite" required>@foreach(['basse','moyenne','haute'] as $v)<option value="{{ $v }}" @selected(old('priorite',$reclamation->priorite ?? 'moyenne')===$v)>{{ ucfirst($v) }}</option>@endforeach</select></label></div>
<label>Description <span class="required">*</span><textarea name="description" rows="8" maxlength="1000" required>{{ old('description',$reclamation->description ?? '') }}</textarea></label>
<label>Pièce jointe (PDF, PNG, JPG — 10 Mo max)<input type="file" name="piece_jointe" accept=".pdf,.png,.jpg,.jpeg"></label>
<p class="muted">La date est enregistrée automatiquement. @isset($reclamation) Le fichier ajouté ne remplace pas les pièces existantes. @endisset</p>