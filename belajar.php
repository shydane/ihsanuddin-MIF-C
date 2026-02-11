<!DOCTYPE html>
<html lang="en">
    <!-- Latest Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<!-- jQuery Library -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<!-- Popper JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<!-- Latest Compiled JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>landingpage</title>
    <style>
        .text-gradient-bw {
             background: linear-gradient(180deg, #c4c4c47d 0%, #202020 100%);
            
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
            
            font-weight: 800;
            display: inline-block;
        }

        .bg-gradient-monochrome {
            background: linear-gradient(180deg, #f8f9fa 0%, #d1d4d7 50%, #adb5bd 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }

        .bg-gradient-luxury {
            background: linear-gradient(45deg, #bf953f, #fcf6ba, #b38728) !important;
            color: #212529 !important; 
            border: none;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .bg-gradient-luxury:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(179, 135, 40, 0.3);
        }

        .bg-gradient-royal {
            background: linear-gradient(135deg, #1a1a1a 0%, #343a40 100%);
            border-left: 5px solid #bf953f; 
        }

        .btn-primary {
            transition: transform 0.3s ease; 
        }

        .btn-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.41);
        }
    </style>
</head>
<body class="bg-gradient-monochrome">
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold text-gradient-bw">Selamat Datang di website kami</h1>
                    <p class="lead">Ini adalah landing page yang dibuat menggunakan Bootstrap sederhana sebagai sarana belajar.</p>
                    <a href="form.php" class="btn btn-primary btn-lg bg-gradient-royal">Daftar Sekarang</a>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?q=80&w=1000&auto=format&fit=crop" 
                        alt="Digital Workspace" 
                        class="img-fluid rounded-10 shadow-lg">
                </div>
            </div>
        </div>
    </section>
</body>
</html>