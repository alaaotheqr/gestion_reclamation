{{--
    Logo unique de RéclaHub : pour changer le logo partout, modifier seulement ce fichier
    (et public/favicon.svg pour l'icône de l'onglet).

    <x-logo />               sur fond foncé : « Récla » en blanc
    <x-logo fond="clair" />  sur fond clair : « Récla » en bleu foncé

    Couleur de la bulle et de « Hub » : variable --couleur-accent de public/css/style.css
    (#38bdf8 est la valeur de secours pour les pages qui ne chargent pas style.css).

    La taille suit la taille du texte (font-size) de l'endroit où le logo est placé.
--}}
@props(['fond' => 'fonce'])
<span {{ $attributes->merge(['style' => 'display:inline-flex;align-items:center;gap:8px;font-weight:800;line-height:1.5;white-space:nowrap;color:'.($fond === 'clair' ? '#1e3a8a' : '#ffffff')]) }}>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="stroke:var(--couleur-accent, #38bdf8);display:block;flex:none;width:1.9em;height:1.9em">
        <path d="M6 3h12a3 3 0 0 1 3 3v8.5a3 3 0 0 1-3 3h-6.5L7 21.5v-4H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3z"/>
        <path d="M12 6.75v4.5M12 14.25h.01"/>
    </svg>
    <span>Récla<span style="color:var(--couleur-accent, #38bdf8)">Hub</span></span>
</span>
