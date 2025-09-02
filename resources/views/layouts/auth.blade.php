<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/output.css" rel="stylesheet">
    <link href="css/signup.css" rel="stylesheet">
    <title>@yield('page-title') | Quiz App</title>

</head>

<body class="brown-bg container flex justify-center items-center h-screen">
    <div class="flex flex-col items-center bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="font-bold text-[30px] pb-[20px]">@yield('title')</h1>
        @yield('content')
    </div>
</body>
</html>
