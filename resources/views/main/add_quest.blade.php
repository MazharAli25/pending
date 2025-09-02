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
        
        .btn-primary:hover {
            background-color: #2a251d;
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
        
        .submit-container {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>

<body>
    <div class="container mx-auto">
        <h1 class="text-4xl font-bold text-center mb-2 text-gray-800"><a href="{{ route('admin.index') }}">Quiz Creator</a></h1>
        <p class="text-center text-gray-600 mb-8">Create and manage your quizzes with ease</p>

        <!-- Questions Section -->
        <div class="card">
            <h2 class="text-2xl font-semibold text-center mb-6 text-gray-700">Quiz Questions</h2>
            <x-success></x-success>
            <x-err></x-err>
            <x-error></x-error>
            
            <!-- Main Form -->
            <form id="quiz-form" method="POST" action="{{ route('question.store') }}">
                @csrf
                
                <div class="w-full flex items-center justify-center mt-5 mb-5">
                    <div class="w-full md:w-2/3 flex-col mb-5">
                        <label for="quiz_id" class="block mb-2 text-sm font-medium pl-[5px]">Add questions to</label>
                        <select id="quiz_id" name="quiz_id" class="border border-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="">Choose a Quiz</option>
                            @foreach ($quizzes as $quiz)
                                <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            
                <div id="questions-container">
                    <!-- Questions will be added here dynamically -->
                </div>
                
                <div class="submit-container">
                    <button type="submit" class="btn-primary px-8 py-3 rounded text-white font-medium shadow-md">
                        Submit All Questions
                    </button>
                </div>
            </form>
            
            <div class="text-center mt-8">
                <button id="add-question-btn" class="btn-secondary px-6 py-3 rounded text-white font-medium shadow-md">
                    + Add New Question
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const questionsContainer = document.getElementById('questions-container');
            const addQuestionBtn = document.getElementById('add-question-btn');
            const quizForm = document.getElementById('quiz-form');
            let questionCount = 0;

            // Function to add a new question form
            function addQuestionForm() {
                questionCount++;
                const questionDiv = document.createElement('div');
                questionDiv.className = 'question-card bg-gray-50 p-6 rounded-lg mb-6 fade-in';
                questionDiv.innerHTML = `
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-medium text-gray-700">Question ${questionCount}</h3>
                        <button type="button" class="text-red-500 hover:text-red-700 remove-question">
                            Remove
                        </button>
                    </div>
                    <div class="mb-5">
                        <label class="block text-gray-700 mb-2">Question Text</label>
                        <input 
                            type="text" 
                            name="questions[${questionCount}][text]"
                            placeholder="Enter your question" 
                            class="form-input border-[1px] rounded p-3 border-gray-300 w-full focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            required
                        >
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="block text-gray-700 mb-2">Option 1</label>
                            <input 
                                type="text" 
                                name="questions[${questionCount}][options][1]"
                                placeholder="Option 1" 
                                class="form-input border-[1px] rounded p-3 border-gray-300 w-full focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Option 2</label>
                            <input 
                                type="text" 
                                name="questions[${questionCount}][options][2]"
                                placeholder="Option 2" 
                                class="form-input border-[1px] rounded p-3 border-gray-300 w-full focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Option 3</label>
                            <input 
                                type="text" 
                                name="questions[${questionCount}][options][3]"
                                placeholder="Option 3" 
                                class="form-input border-[1px] rounded p-3 border-gray-300 w-full focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            >
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Option 4</label>
                            <input 
                                type="text" 
                                name="questions[${questionCount}][options][4]"
                                placeholder="Option 4" 
                                class="form-input border-[1px] rounded p-3 border-gray-300 w-full focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            >
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="block text-gray-700 mb-2">Correct Answer</label>
                        <select name="questions[${questionCount}][correct_option]" class="form-input border-[1px] rounded p-3 border-gray-300 w-full focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required>
                            <option value="">Select correct answer</option>
                            <option value="1">Option 1</option>
                            <option value="2">Option 2</option>
                            <option value="3">Option 3</option>
                            <option value="4">Option 4</option>
                        </select>
                    </div>
                `;

                questionsContainer.appendChild(questionDiv);

                // Add event listener to the remove button
                const removeBtn = questionDiv.querySelector('.remove-question');
                removeBtn.addEventListener('click', function() {
                    questionDiv.classList.add('opacity-0');
                    setTimeout(function() {
                        questionDiv.remove();
                        renumberQuestions();
                    }, 300);
                });
            }

            // Function to renumber questions after removal
            function renumberQuestions() {
                const questions = questionsContainer.querySelectorAll('.question-card');
                questionCount = questions.length;
                questions.forEach((question, index) => {
                    const questionHeader = question.querySelector('h3');
                    questionHeader.textContent = `Question ${index + 1}`;
                    
                    // Update all the input names with the new index
                    const inputs = question.querySelectorAll('input, select');
                    inputs.forEach(input => {
                        const name = input.getAttribute('name');
                        if (name) {
                            input.setAttribute('name', name.replace(/questions\[\d+\]/, `questions[${index + 1}]`));
                        }
                    });
                });
            }

            // Add initial question
            addQuestionForm();

            // Event listener for Add Question button
            addQuestionBtn.addEventListener('click', addQuestionForm);
            
            // Handle form submission
            quizForm.addEventListener('submit', function(e) {
                const quizId = document.getElementById('quiz_id').value;
                if (!quizId) {
                    e.preventDefault();
                    alert('Please select a quiz first');
                    return;
                }
                
                const questions = questionsContainer.querySelectorAll('.question-card');
                if (questions.length === 0) {
                    e.preventDefault();
                    alert('Please add at least one question');
                    return;
                }
            });
        });
    </script>
</body>

</html>