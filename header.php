<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php wp_head(); ?>
    
    <title>Mushalla Ar-Rahman</title>
  </head>
  <body>
    <nav class="container">
      <div class="logo">
        <img src="<?= get_theme_file_uri('/img/logo.svg') ?>" alt="logo" />
      </div>

      <div class="hamburger">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke="#fff"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 6h16M4 12h16m-7 6h7"
          />
        </svg>
      </div>
      <div class="top-menu">
        <div class="close">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-6 w-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="#fff"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </div>
        <ul>

          <?=
            wp_nav_menu( [
              'theme_location' => 'top_menu',
              'container' => false,
            ]);
          ?>

          <!-- <li class="active"><a href="#">Beranda</a></li>
          <li><a href="#">Kegiatan</a></li>
          <li><a href="#">Gallery</a></li>
          <li><a href="#">Contact</a></li>
          <li>
            <a href="#" class="btn-rounded-full bg-green">Kirim Infak</a>
          </li> -->

        </ul>
      </div>
    </nav>