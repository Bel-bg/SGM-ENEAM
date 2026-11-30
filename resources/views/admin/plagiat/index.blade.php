@extends('layouts.admin')

@section('title', 'Détection de plagiat | [SGM]-ENEAM')
@section('page-title', 'Détection de plagiat')

@section('content')
    @include('plagiat._scanner')
@if(isset($memoireCible) && $memoireCible)
<script>
    document.addEventListener('DOMContentLoaded', async function () {
        const url = @json(route('plagiat.analyze-existing', $memoireCible));
        const token = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
            });
            const data = await response.json();
            if (typeof renderReport === 'function') renderReport(data);
            else if (typeof displayResults === 'function') displayResults(data);
        } catch (e) {
            console.error('Erreur analyse automatique :', e);
        }
    });
</script>
@endif

@endsection
