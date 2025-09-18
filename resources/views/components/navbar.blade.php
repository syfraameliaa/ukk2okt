
        <div class="row">
            <div class="col-md-12">
                <nav class="navbar  bg-success-subtle navbar-expand-lg bg-body-tertiary my-4 rounded-3 shadow">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="#">
                            <img src="https://lh6.googleusercontent.com/proxy/J0uUgN9rljxwFf9UmlAP1z5COJfb0t5Y5DMSdr5AhvayemVcRVMF8PAbUOEM-4nwGnCZsNm6Vy4X2ppOnx0SKyU" alt="Bootstrap" width="50" height="50"> SMKN 4 Tasikmalaya
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
                            <ul class="navbar-nav mb-2 mb-lg-0">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is("index") ? "active" : false }}" aria-current="page" href="/index">Beranda</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is("profil") ? "active" : false }}" href="/profil">Profil Sekolah</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is("ekstra") ? "active" : false }}" href="/ekstra">Ekstakurikuler</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is("galeri") ? "active" : false }}" href="/galeri">Galeri dll</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>