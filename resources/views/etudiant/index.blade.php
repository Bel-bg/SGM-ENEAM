<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')
<body>
    @include('includes.header')

    @section('page-title', 'Tableau de bord')
    @include('etudiant.includes.header')

    <main class="etudiant-dashboard-main">
        <div class="etudiant-dashboard-conteneur">

            @if (session('status'))
                <div style="
                    background: #166534;
                    border: 1px solid #166534;
                    border-left: 4px solid #166534;
                    color: #fff;
                    padding: 12px 16px;
                    border-radius: var(--rayon, 6px);
                    margin-bottom: 24px;
                    font-size: 14px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                ">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @include('etudiant.includes.grille')

        </div>
    </main>

    @include('includes.footer')
</body>
</html>
