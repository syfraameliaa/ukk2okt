<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Website Resmi SMKN 4 Tasikmalaya</title>
</head>
<body>
    <x-navbar />
         <!-- EKSTRA -->
         <div class="container">
          <div class="row my-3" >
            <div class="col-12">
                <h2 class="d-flex justify-content-center">Ekstakurikuler</h2>
                <div class="row">
                    @foreach ($data as $item)
                    <div class="col-3">
                        <div class="card">
                            <div class="card-header">
                                <img width="100%" src="{{ $item->image}}" alt="Bootstrap">
                            </div>
                            <div class="card-body">
                                {{ $item->nama_ekstra}}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
          <!-- end ekstra -->

    </div>

    <x-footer /> 
    
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
