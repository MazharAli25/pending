<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/output.css">
    <title>@yield('page-title')</title>
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
      rel="stylesheet"
    />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              "quiz-brown": "#3A3329",
              "quiz-light": "#4D4538",
              "quiz-lighter": "#5E5648",
              "quiz-accent": "#D1B280",
            },
            boxShadow: {
              sidebar: "4px 0 15px -3px rgba(0, 0, 0, 0.1)",
            },
          },
        },
      };
    </script>
</head>
<body>
  <x-nav ></x-nav>

  @yield('content')
    
</body>
</html>
