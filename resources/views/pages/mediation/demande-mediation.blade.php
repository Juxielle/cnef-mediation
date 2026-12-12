@extends('layouts.app')

@section('title', 'Demande de médiation en ligne — Médiation Financière')
@php($breadcrumb = 'Demande de médiation en ligne')

@section('content')
<section id="formulaire" class="sec" style="background:#fff;padding-top:56px;padding-bottom:56px">
  <div class="med-layout">
    <div class="med-form-wrap">
      <div class="stag light" style="background:rgba(232,163,23,.2);color:var(--or)">Formulaire officiel de saisine</div>
      <h1 class="mf-title">Demande de Médiation en Ligne</h1>
      <p class="mf-sub">Procédure 100% gratuite · Réponse sous 5 jours ouvrés · Code confidentiel MF- délivré instantanément</p>

      <form method="POST" action="{{ route('mediation.saisine.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="frow">
          <div class="fg">
            <label class="fl">Prénom *</label>
            <input type="text" class="fi" name="prenom" value="{{ old('prenom') }}" placeholder="Ex : Marie" required>
            @error('prenom') <div class="form-error" style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
          </div>
          <div class="fg">
            <label class="fl">Nom *</label>
            <input type="text" class="fi" name="nom" value="{{ old('nom') }}" placeholder="Ex : Obiang" required>
            @error('nom') <div class="form-error" style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="frow">
          <div class="fg">
            <label class="fl">Email de notification *</label>
            <input type="email" class="fi" name="email" value="{{ old('email') }}" placeholder="votre.email@exemple.ga" required>
            @error('email') <div class="form-error" style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
          </div>
          <div class="fg">
            <label class="fl">Téléphone / WhatsApp</label>
            <input type="tel" class="fi" name="telephone" value="{{ old('telephone') }}" placeholder="+241 07 00 00 00">
          </div>
        </div>

        {{-- Établissement avec les 5 groupes d'adhérents --}}
        <div class="fg">
          <label class="fl">Établissement financier concerné *</label>
          <select class="fsel" name="etablissement" id="etablissement" required>
            <option value="">— Sélectionnez l'établissement financier assujetti —</option>
            @foreach ($etablissements as $groupe => $items)
              <optgroup label="── {{ $groupe }} ──">
                @foreach ($items as $item)
                  <option value="{{ $item }}" @selected(old('etablissement', $selectedEtablissement) === $item)>{{ $item }} ({{ $groupe }})</option>
                @endforeach
              </optgroup>
            @endforeach
          </select>
          @error('etablissement') <div class="form-error" style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
        </div>

        {{-- Nature principale du litige --}}
        <div class="fg">
          <label class="fl">Nature principale du litige *</label>
          <select class="fsel" name="nature_litige" required>
            <option value="">— Sélectionnez le type de différend —</option>
            @foreach ($naturesLitige as $nature)
              <option @selected(old('nature_litige') === $nature)>{{ $nature }}</option>
            @endforeach
          </select>
          @error('nature_litige') <div class="form-error" style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
        </div>

        {{-- Description du litige --}}
        <div class="fg">
          <label class="fl">Description chronologique des faits &amp; Réclamation préalable *</label>
          <textarea class="fta" name="description" rows="5" placeholder="Décrivez les faits, le montant litigieux, la date de votre réclamation écrite adressée à l'établissement et la réponse obtenue ou l'absence de réponse au-delà de 45 jours..." required>{{ old('description') }}</textarea>
          @error('description') <div class="form-error" style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
        </div>

        {{-- Pièces justificatives --}}
        <div class="fg">
          <label class="fl">Pièces justificatives (Relevés, courrier de réclamation préalable, contrats, etc.)</label>
          <div class="upload-zone" onclick="document.getElementById('saisine-file-input').click()"
               ondragover="dragOver(event,'saisine-upload-zone')" ondragleave="dragLeave(event,'saisine-upload-zone')"
               ondrop="dropFiles(event,'saisine-upload-zone','saisine-file-input')" id="saisine-upload-zone">
            <div class="upload-icon"><svg viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg></div>
            <div class="upload-txt">Cliquez ou <strong>glissez-déposez</strong> vos fichiers ici</div>
            <div class="upload-sub">PDF, JPG, PNG, DOCX — max 10 Mo par document — 5 pièces maximum</div>
          </div>
          <input type="file" id="saisine-file-input" name="pieces[]" style="display:none" multiple accept=".pdf,.jpg,.jpeg,.png,.docx" onchange="renderFileList('saisine-file-input','saisine-file-input-list')">
          <div class="file-list" id="saisine-file-input-list"></div>
          @error('pieces.*') <div class="form-error" style="color:#f87171;font-size:12px;margin-top:4px">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn-or" style="width:100%;justify-content:center;margin-top:10px;padding:14px;font-size:15px">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
          Transmettre ma demande et obtenir mon code MF-
        </button>
      </form>
    </div>

    {{-- Colonne informative latérale --}}
    <div>
      <div style="background:var(--gris);border-radius:var(--rl);padding:26px 28px;margin-bottom:24px">
        <h3 style="font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:600;color:var(--txt);margin-bottom:12px">
          Rappel indispensable avant envoi
        </h3>
        <ul style="padding-left:18px;font-size:13px;color:var(--txt2);line-height:1.75;display:flex;flex-direction:column;gap:8px;margin:0">
          <li><strong>Preuve de démarche préalable :</strong> N'oubliez pas de joindre la preuve de votre réclamation écrite préalable (lettre avec décharge, accusé de réception, e-mail avec accusé de lecture).</li>
          <li><strong>Conservation de votre code :</strong> Un code d'identification unique vous sera attribué dès la validation. Conservez-le soigneusement pour le suivi de votre dossier.</li>
          <li><strong>Confidentialité garantie :</strong> Vos coordonnées et données financières ne sont communiquées qu'au Médiateur et à l'établissement mis en cause dans le strict cadre de la conciliation.</li>
        </ul>
      </div>

      <div style="background:var(--vert-c);border:1px solid var(--brd);border-radius:var(--rl);padding:26px 28px;margin-bottom:24px">
        <div style="font-size:11.5px;font-weight:700;color:var(--vert);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px">
          Délais Légaux d'Instruction
        </div>
        <p style="font-size:13.5px;color:var(--txt);line-height:1.7;margin-bottom:10px">
          • Accusé de réception et recevabilité : <strong>5 jours ouvrés</strong><br>
          • Réponse de l'établissement : <strong>15 jours ouvrés</strong><br>
          • Résolution de la médiation : <strong>90 jours maximum</strong>
        </p>
      </div>

      <div style="background:#fff;border:1px solid var(--brd);border-radius:var(--rl);padding:24px 28px">
        <h4 style="font-size:15px;font-weight:600;color:var(--txt);margin-bottom:8px">Une question avant de soumettre ?</h4>
        <p style="font-size:13px;color:var(--txt2);line-height:1.65;margin-bottom:12px">
          Le Secrétariat permanent du CNEF répond à toutes vos questions préliminaires par courriel ou téléphone.
        </p>
        <a href="mailto:mediation@cnef.ga" style="color:var(--vert);font-weight:600;font-size:13px;text-decoration:none">
          ✉️ Poser une question à mediation@cnef.ga →
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
