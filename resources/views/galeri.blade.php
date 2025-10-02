<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bs.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <title>Galeri - SMKN 4 Tasikmalaya</title>
</head>
<body>
    <x-navbar />
      <h2 class="text-center fw-bold my-3">Galeri</h2>
      <div class="container">

        <!-- galeri -->
         <div class="row g-4">
          @foreach ($data as $item )
          <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ $item->img}}" target="_blank">
                <img src="{{ $item->img}}" class="gallery-img" alt="">
            </a>
          </div>
          @endforeach
        </div>
         <!-- tutup galeri -->
        </div>
      <x-footer />
</body>
</html>
