{{-- On donne les données au JavaScript, puis on charge Chart.js (via Vite) --}}
<script>
    window.graphiques = @json($graphiques);
</script>
@vite('resources/js/dashboard.js')
