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
                    <div class="col-md-4">
                        <div class="card h-100 bg-transparent border-0 shadow-sm">
                            <div class="card-body text-center">
                                <img width="50%" src="{{ $item->image}}" alt="Bootstrap">
                                <h5 class="card-title">{{ $item->nama_ekstra}}</h5>
                            </div>
                        </div>
                    </div>
                    @endforeach
            </div>
        </div>
        </div>
    </div>
    <!-- end ekstra -->
    <x-footer /> 
    
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
