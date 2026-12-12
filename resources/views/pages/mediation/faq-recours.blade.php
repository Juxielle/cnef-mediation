@extends('layouts.app')

@section('title', 'Foire aux questions — Médiation Financière')
@php($breadcrumb = 'Foire aux questions')

@section('content')
<section id="faq" class="sec" style="background:#fff;padding-top:56px;padding-bottom:56px">
  <div class="stag">Réponses aux usagers</div>
  <h1 class="sh">Foire Aux Questions (FAQ)</h1>
  <p class="si">Les réponses détaillées aux interrogations les plus courantes sur le recours à la médiation financière.</p>

  <div style="max-width:920px;margin:32px auto 0">
    @foreach ($faqs as $index => $faq)
      <div class="med-faq-item {{ $index === 0 ? 'open' : '' }}" id="faq-item-{{ $index }}">
        <button type="button" class="med-faq-q" onclick="toggleFaq({{ $index }})" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
          <span>{{ $faq['question'] }}</span>
          <svg viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="med-faq-a">
          {{ $faq['reponse'] }}
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection

@push('scripts')
<script>
  function toggleFaq(index) {
    const item = document.getElementById('faq-item-' + index);
    if (!item) return;
    const isOpen = item.classList.contains('open');
    // Fermer les autres (optionnel) ou basculer
    item.classList.toggle('open');
    const btn = item.querySelector('.med-faq-q');
    if (btn) btn.setAttribute('aria-expanded', !isOpen);
  }
</script>
@endpush
