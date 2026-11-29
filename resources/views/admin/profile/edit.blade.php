@extends('layouts.admin')

@section('title', 'Mon Profil | [SGM]-ENEAM')
@section('page-title', 'Mon Profil')
@section('page-subtitle', 'Gérez vos informations personnelles, votre mot de passe et la sécurité de votre compte.')

@section('content')
    <div id="sgm-profile-wrapper" style="display: flex; flex-direction: column; gap: 24px; max-width: 820px;">
        <div style="background: var(--fond-bandeau, #ffffff); border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 28px; box-shadow: 0 2px 10px rgba(24, 30, 43, 0.03);">
            <div style="max-width: 560px;">
                @include('admin.profile.partials.update-profile-information-form')
            </div>
        </div>
        <div style="background: var(--fond-bandeau, #ffffff); border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 28px; box-shadow: 0 2px 10px rgba(24, 30, 43, 0.03);">
            <div style="max-width: 560px;">
                @include('admin.profile.partials.update-password-form')
            </div>
        </div>
        <div style="background: var(--fond-bandeau, #ffffff); border-radius: var(--rayon, 6px); padding: 28px; box-shadow: 0 2px 10px rgba(220, 38, 38, 0.03);">
            <div style="max-width: 560px;">
                @include('admin.profile.partials.delete-user-form')
            </div>
        </div>

    </div>

    <script>
        (function () {
            const wrapper = document.getElementById('sgm-profile-wrapper');
            if (!wrapper) return;

            wrapper.querySelectorAll('.sgm-input').forEach(function (input) {
                input.addEventListener('focus', function () {
                    input.style.borderColor = 'var(--bleu, #2342ae)';
                    input.style.boxShadow = '0 0 0 3px rgba(35, 66, 174, 0.12)';
                });
                input.addEventListener('blur', function () {
                    input.style.borderColor = 'var(--separateur, #cad4e0)';
                    input.style.boxShadow = 'none';
                });
            });

            wrapper.querySelectorAll('.sgm-btn-primary').forEach(function (btn) {
                btn.addEventListener('mouseenter', function () {
                    btn.style.backgroundColor = 'var(--bleu-survol, #1c378f)';
                });
                btn.addEventListener('mouseleave', function () {
                    btn.style.backgroundColor = 'var(--bleu-bouton, #2a52c0)';
                });
            });

            wrapper.querySelectorAll('.sgm-btn-danger').forEach(function (btn) {
                btn.addEventListener('mouseenter', function () {
                    btn.style.backgroundColor = '#b91c1c';
                });
                btn.addEventListener('mouseleave', function () {
                    btn.style.backgroundColor = '#dc2626';
                });
            });
        })();
    </script>
@endsection
