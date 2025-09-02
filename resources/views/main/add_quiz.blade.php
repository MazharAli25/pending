<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Quiz Creator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 25px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        h1 {
            text-align: center;
            color: #2d3748;
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 2.5rem;
        }

        .form-input {
            transition: all 0.3s ease;
        }

        .form-input:focus {
            border-color: #3b342a;
            box-shadow: 0 0 0 3px rgba(58, 51, 41);
        }

        .btn-primary {
            background-color: #3A3329;
            transition: all 0.3s ease;
        }

        .btn-secondary {
            background-color: #4b5563;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #374151;
            transform: translateY(-2px);
        }

        .question-card {
            border-left: 4px solid #6b5543;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="container mx-auto">
        <h1 class="text-4xl font-bold text-center mb-2 text-gray-800"><a href="{{ route('admin.index') }}">Quiz Creator</a></h1>
        <p class="text-center text-gray-600 mb-8">Create and manage your quizzes with ease</p>

        <!-- Add Quiz Section -->
        <div class="card mb-8">
            <h2 class="text-2xl font-semibold text-center mb-6 text-gray-700">Create New Quiz</h2>
            <form action="{{ route('quiz.store') }}" class="max-w-2xl mx-auto" method="Post">
                @csrf
                <x-success></x-success>
                <x-err></x-err>
                <x-error></x-error>

                <div class="mb-5">
                    <label class="block text-gray-700 mb-2" for="quiz-title">Quiz Title</label>
                    <input id="quiz-title" name="quiz_title" type="text" placeholder="Enter quiz title"
                        class="form-input border-[1px] rounded p-3 border-gray-300 w-full focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
                 <div class="mb-6 ">
                    <label for="class" class="block text-gray-700 mb-2">Class</label>
                    <select type="text" id="class" name="class" class="w-full p-2 border border-gray-300 rounded">
                        <option value="">For Class</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                    </select>    
                </div>
                <div class="mb-5">
                    <label class="block text-gray-700 mb-2" for="quiz-description">Description</label>
                    <textarea id="quiz-description" name="quiz_content" placeholder="Enter quiz description"
                        class="form-input border-[1px] rounded p-3 border-gray-300 w-full h-32 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"></textarea>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn-primary px-6 py-3 rounded text-white font-medium shadow-md">
                        Create Quiz
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
