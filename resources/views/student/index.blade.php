<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/output.css">
    <title>Student Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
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
    <x-nav></x-nav>
    <x-success></x-success>
    <x-err></x-err>
    <x-error></x-error>
    <!-- Cards -->
    <div class="flex justify-center">
        <div class="cards container flex mt-[20px] items-center gap-[5px]">
            @if ($quizzes->count() > 0)
            @foreach ($quizzes as $quiz)
                <div class="bg-white p-4 rounded shadow text-black border-l-4 border-blue-500 w-[33%]">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-2 rounded-full mr-3">
                            <i class="fas fa-question text-blue-500"></i>
                        </div>
                        <div class=" flex flex-col gap-[10px] mt-[5px]">
                            <p class="text-gray-500 text-[20px] font-bold">Attend {{ ucfirst($quiz->title) }} Quiz</p>
                            <!-- <button class="bg-border-blue-500">Add</button> -->
                            <a
                                href="{{ route('student.show', $quiz) }}"
                                class="btn-sm bg-blue-500 text-white px-[8px] py-[2px] rounded hover:bg-blue-600 transition text-center cursor-pointer w-[100px]">
                                Attend
                            </a>
                        </div>
                    </div>
                </div>
                
            @endforeach
            @else
                <div class="flex w-screen justify-center mt-[20px]">
                    <p class="font-bold text-[25px] bg-gray-100 p-4">NO QUIZ FOUND FOR YOUR CLASS</p>
                </div>
            @endif

        </div>
    </div>
</body>

</html>
