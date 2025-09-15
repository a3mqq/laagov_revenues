<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.3.0/paper.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai&family=Cairo:wght@300&display=swap" rel="stylesheet">
    <title>طباعة الترخيص المطار</title>

    <style>
        section.sheet {
            background-image: url('/assets/images/license.png?v=1');
            background-size: cover;
            padding: 0px !important;
            margin: 0px !important;
            position: relative !important;
        }

        body {
            background: #fff !important;
            font-family: 'Almarai', sans-serif;
        }


        section.sheet {
            color: "#000" !important;
        }

        .version {
            position: absolute;
            top: 211px;
            font-size: 20px;
            left: 9cm;
        }

        .license {
            position: absolute;
            top: 239px;
            font-size: 20px;
            left: 7.5cm;
        }

        .exipration_date {
            position: absolute;
            top: 239px;
            font-size: 20px;
            left: 7.5cm;
        }

        .exipration_date {
            position: absolute;
            top: 269px;
            font-size: 20px;
            left: 8.5cm;
        }

        .name {
            position: absolute;
            top: 335px;
            font-size: 20px;
            left: 8.5cm;
        }

        .code {
            position: absolute;
            top: 376px;
            font-size: 20px;
            right: 6.5cm;
        }

        .city {
            position: absolute;
            top: 413px;
            font-size: 20px;
            right: 6.5cm;
        }

        .lat {
            position: absolute;
            top: 453px;
            font-size: 17px;
            left: 1.5cm;
        }

        .long {
            position: absolute;
            top: 453px;
            font-size: 17px;
            right: 6.5cm;
        }
    </style>
</head>

<body class="A4">

    <section class="sheet">
        <span class="version">v1.0.0</span>
        <span class="license">{{$airport->license_key}}</span>
        <span class="exipration_date">{{$airport->exipration_date}}</span>
        <span class="name">{{$airport->name}}</span>
        <span class="code">{{$airport->code}}</span>
        <span class="city">{{$airport->city}}</span>
        <span class="lat">{{$airport->lat}}</span>
        <span class="long">{{$airport->long}}</span>
    </section>

    <script>
        setTimeout(() => {
            window.print()
        }, 400);
    </script>
</body>

</html>