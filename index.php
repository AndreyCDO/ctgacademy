<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (currentUser()) {
    redirect('/dashboard.php');
}

$success = flash('success');
$error = flash('error');
$shouldOpenAuth = $success || $error;

?>
<!doctype html>
<html lang="ru">
  <head>
    <!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=108565187', 'ym');

    ym(108565187, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/108565187" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Академия Криптотрейдинга | ctgacademy.ru</title>
    <meta name="description" content="Академия Криптотрейдинга — обучение торговле криптовалютой с помощью ботов." />

    <link rel="stylesheet" href="styles.css" />

    <!-- FAVICON -->
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon_io/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon_io/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon_io/favicon-16x16.png">
    <link rel="icon" href="/favicon_io/favicon.ico" type="image/x-icon">
    <link rel="manifest" href="/favicon_io/site.webmanifest">
    <meta name="theme-color" content="#0b1020">

    <style>
      .hero-banner {
        display: block;
        margin: 2.5rem 0 0;
        width: 100%;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid rgba(87, 181, 255, 0.25);
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }

      .hero-banner:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 40px rgba(0,0,0,0.35);
      }

      .hero-banner img {
        width: 100%;
        height: auto;
        display: block;
      }

      @media (max-width: 600px) {
        .hero-banner {
          border-radius: 12px;
        }
      }
    </style>

  </head>

  <body>

    <header class="hero">
      <div class="container">
        <h1>Крипторг Академия</h1>
        <p>
          Обучаем современному криптотрейдингу и показываем, как использовать
          торговых ботов для уверенной и системной работы на рынке.
        </p>

        <button id="authToggle" type="button" class="hero-cta">
          Вход / Регистрация
        </button>
      </div>
    </header>

    <main class="container">

      <?php if ($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <section
        id="authSection"
        class="auth-grid<?= $shouldOpenAuth ? '' : ' is-hidden' ?>"
        aria-label="Авторизация"
      >
        <article class="card">
          <h2>Регистрация</h2>
          <form action="/register.php" method="post" class="form">
            <label>
              Email
              <input type="email" name="email" required />
            </label>
            <label>
              Пароль
              <input type="password" name="password" minlength="8" required />
            </label>
            <button type="submit">Создать аккаунт</button>
          </form>
        </article>

        <article class="card">
          <h2>Вход</h2>
          <form action="/login.php" method="post" class="form">
            <label>
              Email
              <input type="email" name="email" required />
            </label>
            <label>
              Пароль
              <input type="password" name="password" required />
            </label>
            <button type="submit">Войти</button>
          </form>
        </article>
      </section>

      <section class="socials" aria-label="Социальные сети">
        <div class="card">
          <h2>Мы в социальных сетях</h2>
          <ul>
            <li><a href="https://vkvideo.ru/@club235515025" target="_blank">ВК</a></li>
            <li><a href="https://www.youtube.com/@limonovka" target="_blank">YouTube</a></li>
            <li><a href="https://rutube.ru/channel/3811875" target="_blank">RuTube</a></li>
            <li><a href="https://t.me/+_MFj8nYmcRAwN2Vi" target="_blank">Telegram</a></li>
          </ul>
        </div>
      </section>

      <!-- 🚀 БАННЕР В САМОМ НИЗУ -->
      <a href="https://cryptorg.net/?ref=101002"
         target="_blank"
         rel="noopener noreferrer"
         class="hero-banner">

        <img src="/images/cryptorg_banner_3.jpg" alt="Cryptorg Banner">
      </a>

    </main>

    <script>
      const authSection = document.getElementById("authSection");
      const authToggle = document.getElementById("authToggle");

      if (authSection && authToggle) {
        const openAuth = () => {
          authSection.classList.remove("is-hidden");
          authSection.scrollIntoView({ behavior: "smooth", block: "start" });
          authToggle.textContent = "Скрыть форму входа";
        };

        authToggle.addEventListener("click", () => {
          if (authSection.classList.contains("is-hidden")) {
            openAuth();
            return;
          }

          authSection.classList.add("is-hidden");
          authToggle.textContent = "Вход / Регистрация";
        });

        if (window.location.search.includes("auth=open")) {
          openAuth();
        }
      }
    </script>

  </body>
</html>