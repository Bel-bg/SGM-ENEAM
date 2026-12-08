<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')
    <body>
        @include('includes.header')

        <main>
            @include('includes.hero')
            @include('includes.liens-rapides')
            @include('includes.apropos')
            @include('includes.topmemoire')
            @include('includes.plagiat')
            @include('includes.faq')
            @yield('content')
        </main>

        @include('includes.footer')
    </body>
</html>