@extends('layouts.admin')

@section('title', 'Détection de plagiat | [SGM]-ENEAM')
@section('page-title', 'Détection de plagiat')

@section('content')
    @include('plagiat._scanner')
@endsection
