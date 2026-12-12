@extends('layouts.app')

@section('title', 'Recours à la Médiation Financière — Saisine, Formulaire & Suivi — CNEF Gabon')
@php($breadcrumb = 'Recours à la médiation')

@section('content')
{{-- HERO RECOURS --}}
<section class="sec" style="background:var(--vert-f);padding-top:48px;padding-bottom:52px">
  <div class="stag light">Rubrique Officielle B.3 · Procédure de Saisine</div>
  <h1 class="sh light" style="font-size:clamp(26px,5vw,38px);margin-bottom:12px">
    Recours à la Médiation Financière
  </h1>
  <p class="si light" style="max-width:820px;margin-bottom:24px">
    Informez-vous sur les conditions de recevabilité, choisissez votre voie de saisine, transmettez votre dossier via notre formulaire sécurisé et suivez en continu l'avancement de votre réclamation.
  </p>

  {{-- Sous-navigation interne rapide --}}
  <div class="med-subnav" style="border-bottom-color:rgba(255,255,255,.15);margin-bottom:0">
    <a href="#saisine-info" class="med-subnav-btn" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff">
      1. Saisine du Médiateur
    </a>
    <a href="{{ route('mediation.recours.voies') }}" class="med-subnav-btn" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff">
      1. Voies de saisine
    </a>
    <a href="{{ route('mediation.recours.demande') }}" class="med-subnav-btn" style="background:var(--or);border-color:var(--or);color:#0A2518;font-weight:700">
      2. Demande de médiation en ligne
    </a>
    <a href="{{ route('mediation.suivi') }}" class="med-subnav-btn" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff">
      3. Suivi des demandes
    </a>
    <a href="{{ route('mediation.recours.faq') }}" class="med-subnav-btn" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.2);color:#fff">
      4. FAQ
    </a>
  </div>
</section>

{{-- ========================================================================= --}}
{{-- ── 1. SAISINE DU MÉDIATEUR (QUI ? QUAND ? QUELS LITIGES ? COMMENT ?) ──  --}}
{{-- ========================================================================= --}}
<section id="saisine-info" class="sec" style="background:#fff;padding-top:56px;padding-bottom:56px">
  <div class="stag">1. Modalités Préalables</div>
  <h2 class="sh">Saisine du Médiateur : Qui ? Quand ? Quels litiges ? Comment ?</h2>
  <p class="si">
    Pour être recevable, votre demande de médiation financière doit satisfaire aux conditions légales fixées par le Décret N° 0121/PR/MEP et l'Arrêté N° 001.25 MEP.
  </p>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:22px;margin-top:32px">
    {{-- QUI ? --}}
    <div style="background:var(--gris);border:1px solid var(--brd);border-radius:var(--rl);padding:24px">
      <div style="width:38px;height:38px;border-radius:8px;background:var(--vert-c);display:grid;place-items:center;color:var(--vert);font-weight:700;font-size:16px;margin-bottom:14px">
        👤
      </div>
      <h3 style="font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:600;color:var(--txt);margin-bottom:10px">
        Qui peut saisir ?
      </h3>
      <p style="font-size:13px;color:var(--txt2);line-height:1.7;margin:0">
        Toute <strong>personne physique</strong> consommatrice (épargnant, emprunteur, titulaire d'un compte bancaire, de microfinance ou de paiement mobile, souscripteur ou assuré) agissant pour des besoins strictement personnels et non professionnels.
      </p>
    </div>

    {{-- QUAND ? --}}
    <div style="background:var(--gris);border:1px solid var(--brd);border-radius:var(--rl);padding:24px">
      <div style="width:38px;height:38px;border-radius:8px;background:var(--or-p);display:grid;place-items:center;color:var(--or-d);font-weight:700;font-size:16px;margin-bottom:14px">
        ⏱️
      </div>
      <h3 style="font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:600;color:var(--txt);margin-bottom:10px">
        Quand saisir ?
      </h3>
      <p style="font-size:13px;color:var(--txt2);line-height:1.7;margin:0">
        Obligatoirement <strong>après une réclamation écrite restée sans réponse pendant 45 jours</strong> auprès de votre établissement, ou après réception d'un refus écrit insatisfaisant. La saisine doit intervenir au plus tard dans un délai de <strong>1 an</strong>.
      </p>
    </div>

    {{-- QUELS LITIGES ? --}}
    <div style="background:var(--gris);border:1px solid var(--brd);border-radius:var(--rl);padding:24px">
      <div style="width:38px;height:38px;border-radius:8px;background:var(--bleu-c);display:grid;place-items:center;color:var(--bleu);font-weight:700;font-size:16px;margin-bottom:14px">
        ⚖️
      </div>
      <h3 style="font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:600;color:var(--txt);margin-bottom:10px">
        Quels litiges ?
      </h3>
      <p style="font-size:13px;color:var(--txt2);line-height:1.7;margin:0">
        Frais et agios contestés, cartes bancaires, opérations Airtel Money/Moov Money débitées à tort, difficultés de remboursement de crédit, blocage ou clôture de compte, non-règlement d'un sinistre d'assurance ou litige boursier.
      </p>
    </div>

    {{-- COMMENT ? --}}
    <div style="background:var(--gris);border:1px solid var(--brd);border-radius:var(--rl);padding:24px">
      <div style="width:38px;height:38px;border-radius:8px;background:var(--vert-c);display:grid;place-items:center;color:var(--vert);font-weight:700;font-size:16px;margin-bottom:14px">
        📄
      </div>
      <h3 style="font-family:'Space Grotesk',sans-serif;font-size:17px;font-weight:600;color:var(--txt);margin-bottom:10px">
        Comment constituer le dossier ?
      </h3>
      <p style="font-size:13px;color:var(--txt2);line-height:1.7;margin:0">
        En rédigeant un résumé chronologique des faits et en joignant <strong>impérativement la copie de la réclamation écrite préalable</strong> avec accusé de réception ou cachet, ainsi que tous les justificatifs (relevés, contrats, courriels).
      </p>
    </div>
  </div>
</section>
@endsection
