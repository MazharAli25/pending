<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/output.css">
    <title>Teacher Dashboard</title>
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
    <div class="navbar bg-quiz-brown text-white shadow-md">
        <div class="flex items-center justify-between p-4  w-screen text-white">
            <h1 class="text-xl font-bold">Teacher Dashboard</h1>
            <div class="flex space-x-4 p-1">
                <a href="#" class="hover:underline">Home</a>
                <a href="#" class="hover:underline">Profile</a>
                <a href="#" class="hover:underline">Settings</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                  @csrf
                  <button href="{{ route('logout') }}" class="hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </div>
    <!-- Cards -->
    <div class="flex justify-center flex-wrap">
        <div class="cards container flex mt-[20px] items-center justify-center gap-[10px]">

            <div class="bg-white p-4 rounded shadow text-black border-l-4 border-blue-500 w-[50%]">
              <div class="flex items-center">
                <div class="bg-blue-100 p-2 rounded-full mr-3">
                  <i class="fas fa-question text-blue-500"></i>
                </div>
                <div class=" flex flex-col gap-[10px] mt-[5px]">
                  <p class="text-gray-500 text-[20px] font-bold">Add Quiz</p>
                  <!-- <button class="bg-border-blue-500">Add</button> -->
                  <button class="btn-sm bg-blue-500 text-white px-[8px] py-[2px] rounded hover:bg-blue-600 transition">
                   <a href="{{ route('quiz.create') }}"> Add</a>
                  </button>
                </div>
              </div>
            </div>
            
            <div class="bg-white p-4 rounded shadow text-black border-l-4 border-green-500 w-[50%]">
              <div class="flex items-center">
                <div class="bg-blue-100 p-2 rounded-full mr-3">
                  <i class="fas fa-question text-green-500"></i>
                </div>
                <div class=" flex flex-col gap-[10px] mt-[5px]">
                  <p class="text-gray-500 text-[20px] font-bold">Add Questions</p>
                  <!-- <button class="bg-border-blue-500">Add</button> -->
                  <button class="btn-sm bg-green-500 text-white px-[8px] py-[2px] rounded hover:bg-green-600 transition">
                    <a href="{{ route('question.index') }}">View</a>
                  </button>
                </div>
              </div>
            </div>
            <div class="bg-white p-4 rounded shadow text-black border-l-4 border-yellow-500 w-[50%]">
              <div class="flex items-center">
                <div class="bg-blue-100 p-2 rounded-full mr-3">
                  <i class="fas fa-question text-yellow-500"></i>
                </div>
                <div class=" flex flex-col gap-[10px] mt-[5px]">
                  <p class="text-gray-500 text-[20px] font-bold">View Questions</p>
                  <!-- <button class="bg-border-blue-500">Add</button> -->
                  <button class="btn-sm bg-yellow-500 text-white px-[8px] py-[2px] rounded hover:bg-yellow-600 transition">
                    <a href="{{ route('questions') }}">View</a>
                  </button>
                </div>
              </div>
            </div>
        </div>
    </div>
</body>
</html>