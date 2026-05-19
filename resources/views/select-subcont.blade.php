<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Subcont</title>

    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#f3f4f6;
            font-family:Arial;
        }

        .card{
            background:white;
            padding:40px;
            border-radius:16px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
            width:350px;
        }

        h1{
            margin-top:0;
            margin-bottom:25px;
        }

        select{
            width:100%;
            padding:12px;
            border-radius:8px;
            border:1px solid #ccc;
            margin-bottom:20px;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#2563eb;
            color:white;
            font-size:16px;
            cursor:pointer;
        }

        button:hover{
            background:#1d4ed8;
        }
    </style>
</head>
<body>

<div class="card">

    <h1>Pilih Subcont</h1>

    <form action="{{ route('select-subcont.store') }}" method="POST">
        @csrf

        <select name="subcont_id" required>
            <option value="">Pilih Subcont</option>

            @foreach($subconts as $subcont)
                <option value="{{ $subcont->id }}">
                    {{ $subcont->nama_subcont }}
                </option>
            @endforeach
        </select>

        <button type="submit">
            Masuk
        </button>
    </form>

</div>

</body>
</html>