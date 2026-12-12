@extends('layouts.app')

@section('title', 'Voies de saisine — Médiation Financière')
@php($breadcrumb = 'Voies de saisine')

@section('content')
<section id="voies-saisine" class="sec" style="background:var(--gris);padding-top:56px;padding-bottom:56px">
  <div class="stag">Modalités pratiques</div>
  <h1 class="sh">Les 3 Voies Officielles de Saisine</h1>
  <p class="si">Vous disposez de trois canaux homologués pour transmettre votre dossier de réclamation au Médiateur Financier :</p>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;margin-top:32px">
    {{-- Voie 1 : En ligne --}}
    <div style="background:#fff;border:2px solid var(--vert);border-radius:var(--rl);padding:28px;display:flex;flex-direction:column;justify-content:space-between">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <span style="font-size:11px;font-weight:700;color:var(--vert);background:var(--vert-c);padding:3px 9px;border-radius:6px;text-transform:uppercase">
            Voie 1 · Recommandée
          </span>
          <span style="font-size:11px;color:var(--txt3);font-weight:600">24h/24 · 7j/7</span>
        </div>
        <h3 style="font-family:'Space Grotesk',sans-serif;font-size:18px;font-weight:600;color:var(--txt);margin-bottom:10px">
          Saisine Numérique en Ligne
        </h3>
        <p style="font-size:13px;color:var(--txt2);line-height:1.65;margin-bottom:14px">
          Remplissez directement le formulaire officiel ci-dessous. Téléversez vos justificatifs au format PDF ou image. Votre dossier est instantanément enregistré.
        </p>
        <div style="background:var(--vert-c);border-radius:8px;padding:12px;font-size:12px;color:var(--vert-f);line-height:1.5">
          ✓ Délivrance immédiate de votre <strong>code confidentiel MF-</strong><br>
          ✓ Accusé de réception officiel instantané par courriel
        </div>
      </div>
      <div style="margin-top:20px">
        <a href="{{ route('mediation.recours.demande') }}" class="btn-or" style="width:100%;justify-content:center">
          Accéder au formulaire en ligne ↓
        </a>
      </div>
    </div>

    {{-- Voie 2 : Courrier postal --}}
    <div style="background:#fff;border:1px solid var(--brd);border-radius:var(--rl);padding:28px;display:flex;flex-direction:column;justify-content:space-between">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <span style="font-size:11px;font-weight:700;color:var(--txt2);background:var(--gris);padding:3px 9px;border-radius:6px;text-transform:uppercase">
            Voie 2 · Voie Postale
          </span>
          <span style="font-size:11px;color:var(--txt3);font-weight:600">Pli recommandé</span>
        </div>
        <h3 style="font-family:'Space Grotesk',sans-serif;font-size:18px;font-weight:600;color:var(--txt);margin-bottom:10px">
          Courrier sous pli recommandé
        </h3>
        <p style="font-size:13px;color:var(--txt2);line-height:1.65;margin-bottom:14px">
          Adressez votre lettre circonstanciée accompagnée de toutes les pièces justificatives en recommandé avec accusé de réception à l'adresse officielle :
        </p>
        <div style="background:var(--gris);border-radius:8px;padding:12px;font-size:12px;color:var(--txt);line-height:1.5;font-family:monospace">
          Monsieur le Médiateur Financier<br>
          Secrétariat Général du CNEF<br>
          Direction Nationale de la BEAC<br>
          BP 112 Libreville, République Gabonaise
        </div>
      </div>
      <div style="margin-top:20px;font-size:12px;color:var(--txt3)">
        Délai d'enregistrement : 5 jours à réception du courrier.
      </div>
    </div>

    {{-- Voie 3 : Dépôt physique --}}
    <div style="background:#fff;border:1px solid var(--brd);border-radius:var(--rl);padding:28px;display:flex;flex-direction:column;justify-content:space-between">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <span style="font-size:11px;font-weight:700;color:var(--txt2);background:var(--gris);padding:3px 9px;border-radius:6px;text-transform:uppercase">
            Voie 3 · Accueil Physique
          </span>
          <span style="font-size:11px;color:var(--txt3);font-weight:600">En mains propres</span>
        </div>
        <h3 style="font-family:'Space Grotesk',sans-serif;font-size:18px;font-weight:600;color:var(--txt);margin-bottom:10px">
          Dépôt direct au Secrétariat MF
        </h3>
        <p style="font-size:13px;color:var(--txt2);line-height:1.65;margin-bottom:14px">
          Déposez physiquement votre dossier complet contre récépissé daté et numéroté aux guichets d'accueil du Secrétariat Général du CNEF :
        </p>
        <div style="background:var(--gris);border-radius:8px;padding:12px;font-size:12px;color:var(--txt);line-height:1.5">
          📍 Siège de la BEAC Libreville, Boulevard Triomphal Omar Bongo<br>
          🕒 Du lundi au vendredi : <strong>8h00 – 15h30</strong>
        </div>
      </div>
      <div style="margin-top:20px;font-size:12px;color:var(--vert);font-weight:600">
        Récépissé de dépôt immédiat remis sur place.
      </div>
    </div>
  </div>
</section>
@endsection
