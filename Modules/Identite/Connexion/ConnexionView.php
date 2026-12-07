<?php
final class ConnexionView
{
    /** Page complète (sans menu) : panneau visuel du club + formulaire. */
    public static function page(Context $c, ?string $erreur, string $email = '', ?string $avertissement = null): string
    {
        $err = $erreur ? '<p class="flash ko" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($erreur) . '</span></p>' : '';
        if ($avertissement) {
            $err .= '<p class="flash alerte" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($avertissement) . '</span></p>';
        }
        $csrf = Html::csrfField($c->session);
        $e = Html::e($email);
        $ballon = Icones::svg('ballon', 26);
        return <<<HTML
<div class="connexion">
  <section class="connexion-visuel">
    <div class="marque" style="padding:0"><span class="marque-logo">$ballon</span><span><b>Waylo</b><small>Volley Club</small></span></div>
    <div><h2>Un club, <em>une équipe</em>, un planning.</h2>
    <p>Séances, présences et événements du club, au même endroit.</p></div>
    <p class="petit">Saison 2026-2027</p>
  </section>
  <section class="connexion-form">
    <form method="post" action="?p=connexion">
      <h1>Connexion</h1>
      <p class="muted">Accédez à votre espace club.</p>
      $err
      $csrf
      <label for="email">Adresse e-mail</label><input id="email" type="email" name="email" value="$e" required autofocus autocomplete="username">
      <label for="mdp">Mot de passe</label><input id="mdp" type="password" name="mot_de_passe" required autocomplete="current-password">
      <button>Se connecter</button>
      <p class="petit muted" style="margin-top:1rem">Mot de passe perdu ? Demandez sa réinitialisation à un administrateur du club.</p>
    </form>
  </section>
</div>
HTML;
    }
}
