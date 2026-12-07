@extends('layouts.bibliothecaire')

@section('title', 'Tableau de bord')
@section('subtitle', 'Suivez les mémoires déposés et préparez leur validation.')

@section('content')
    @include('bibliothecaire.dashboard.sections.statistiques')

    <div class="mt-8 grid items-start gap-8 xl:grid-cols-[1.7fr_1fr]">
        @include('bibliothecaire.dashboard.sections.a-verifier')
        @include('bibliothecaire.dashboard.sections.numerisation')
    </div>
@endsection
