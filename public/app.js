// Waylo Volley : petits comportements d'interface. Tout fonctionne sans JS (progressive enhancement),
// ce script ajoute seulement : fiche rapide du calendrier, confirmation avant action sensible, fermeture du menu mobile.
(function () {
  'use strict';
  var toggle = document.getElementById('nav-toggle');
  document.addEventListener('click', function (e) {
    var t = e.target;
    // Fermer le menu mobile après un clic sur un lien
    if (toggle && t.closest && t.closest('.lateral nav a')) { toggle.checked = false; }

    // Fiche rapide d'une séance / d'un événement dans le calendrier : <button data-fiche='{...}'>
    var b = t.closest && t.closest('[data-fiche]');
    var dlg = document.getElementById('fiche-dialog');
    if (b && dlg && typeof dlg.showModal === 'function') {
      e.preventDefault();
      var d = JSON.parse(b.getAttribute('data-fiche'));
      dlg.querySelector('[data-f=titre]').textContent = d.titre;
      dlg.querySelector('[data-f=quand]').textContent = d.quand;
      dlg.querySelector('[data-f=duree]').textContent = d.duree;
      dlg.querySelector('[data-f=lieu]').textContent = d.lieu;
      dlg.querySelector('[data-f=type]').textContent = d.type;
      dlg.querySelector('[data-f=coach]').textContent = d.coach || '–';
      dlg.querySelector('[data-f=info]').textContent = d.info || '';
      dlg.querySelector('[data-f=lien]').setAttribute('href', d.lien);
      dlg.showModal();
    }
    if (t.closest && t.closest('[data-fermer]') && dlg) { dlg.close(); }
    if (t === dlg) { dlg.close(); }
  });
  // Confirmation avant une action destructive : <form data-confirm="Message">
  document.addEventListener('submit', function (e) {
    var m = e.target.getAttribute && e.target.getAttribute('data-confirm');
    if (m && !window.confirm(m)) { e.preventDefault(); }
  });
  // Sélecteurs mois / année du calendrier : envoi automatique au changement
  document.querySelectorAll('form[data-auto] select').forEach(function (sel) {
    sel.addEventListener('change', function () { sel.form.submit(); });
  });
  // Pointage : bouton "Tous présents"
  var tous = document.querySelector('[data-tous-presents]');
  if (tous) {
    tous.addEventListener('click', function () {
      document.querySelectorAll('input[type=radio][value=present]').forEach(function (r) { r.checked = true; });
    });
  }
})();
