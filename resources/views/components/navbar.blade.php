<div class="sticky-top mb-3">
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg bg-success-subtle bg-body-tertiary rounded-3 shadow">
        <div class="container-fluid">
            <img src="https://smkn4tsm-frida.vercel.app/_nuxt/LOGO-SMK4.Ba-Cc_BE.png" alt="Bootstrap" width="45" height="50">
          <a class="navbar-brand" href="#">SMK Negeri 4 Tasikmalaya</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link {{ request()->is("index") ? "active" : false }}" aria-current="page" href="/index">Beranda</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is("profil") ? "active" : false }}" href="/profil">Profil</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is("ekstra") ? "active" : false }}" href="/ekstra">Ekstrakurikuler</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is("galeri") ? "active" : false }}" href="/galeri">Galeri</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <!-- tutup navbar -->
</div>