<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f8fafc;
            font-family:'Segoe UI',sans-serif;
        }

        .hero-image{
            width:100%;
            height:500px;
            object-fit:cover;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,.15);
        }

        .article-card{
            background:#fff;
            border:none;
            border-radius:20px;
            padding:40px;
            box-shadow:0 5px 25px rgba(0,0,0,.08);
        }

        .category-badge{
            background:#0d6efd;
            color:white;
            padding:8px 15px;
            border-radius:30px;
            font-size:14px;
        }

        .tag-badge{
            background:#e9ecef;
            color:#333;
            padding:8px 15px;
            border-radius:30px;
            margin-right:5px;
        }

        .article-content{
            line-height:2;
            text-align:justify;
            font-size:17px;
        }

        .author-card{
            border:none;
            border-radius:20px;
            background:linear-gradient(135deg,#0d6efd,#3d7cff);
            color:white;
            padding:30px;
            box-shadow:0 10px 25px rgba(13,110,253,.25);
        }

        .author-avatar{
            width:80px;
            height:80px;
            border-radius:50%;
            background:white;
            color:#0d6efd;
            font-size:35px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
        }

        .article-title{
            font-weight:700;
            font-size:42px;
        }

        @media(max-width:768px){

            .hero-image{
                height:250px;
            }

            .article-title{
                font-size:28px;
            }
        }

    </style>
</head>
<body>

<div class="container py-5">

    {{-- Cover --}}
    <img
        src="{{ asset('storage/'.$article->image) }}"
        class="hero-image img-fluid mb-4"
        alt="{{ $article->title }}"
    >

    {{-- Artikel --}}
    <div class="article-card">

        <span class="category-badge">
            {{ $article->category->name }}
        </span>

        <h1 class="article-title mt-3">
            {{ $article->title }}
        </h1>

        <div class="mt-3 mb-4">

            @foreach($article->tags as $tag)
                <span class="tag-badge">
                    #{{ $tag->name }}
                </span>
            @endforeach

        </div>

        <hr>

        <div class="article-content">

            {!! nl2br(e($article->content)) !!}

        </div>

    </div>

    {{-- Profil Penulis --}}
    <div class="author-card mt-5">

        <div class="row align-items-center">

            <div class="col-md-2 text-center mb-3">

                <div class="author-avatar mx-auto">
                    {{ strtoupper(substr($article->user->name,0,1)) }}
                </div>

            </div>

            <div class="col-md-10">

                <h3>
                    {{ $article->user->name }}
                </h3>

                <p class="mb-2">
                    <strong>No. Telepon :</strong>
                    {{ $article->user->profile->phone ?? '-' }}
                </p>

                <p class="mb-0">
                    <strong>Biografi :</strong><br>
                    {{ $article->user->profile->bio ?? '-' }}
                </p>

            </div>

        </div>

    </div>

</div>

</body>
</html>