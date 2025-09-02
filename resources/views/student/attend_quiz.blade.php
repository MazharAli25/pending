    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Attempt Quiz</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-gray-100">

        <div class="max-w-4xl mx-auto mt-10 bg-white shadow-lg rounded-2xl p-8">
            <x-success></x-success>
            <x-err></x-err>
            <x-error></x-error>
            <h1 class="text-3xl font-bold text-center mb-3">{{ ucFirst($questions[0]->quiz->title) }} Basics Quiz</h1>
            <h1 class="text-2xl text-gray-500 font-bold text-center mb-3">Question {{ $questions->currentPage() }} of
                {{ $questions->lastPage() }}</h1>
            <p class="text-gray-600 text-center mb-8">Select the correct answers and click submit when you're done.</p>
            {{-- {{ $questions }} --}}
            <form method="POST" action="{{ route('student.mcqRecord', ['quiz' => $questions[0]->quiz_id]) }}">
                @csrf

                @foreach ($questions as $question)
                    <div class="mb-3 pb-6 pl-12">
                        <h2 class="text-lg font-semibold mb-4">{{ $question->question }}</h2>
                        <div class="space-y-3">
                            <input type="hidden" name="question" value="{{ $question->id }}">
                            <input type="hidden" name="quiz_id" value="{{ $question->quiz_id }}">
                            @foreach ($question->options as $option)
                                <label
                                    class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="options" value="{{ $option->id }}"
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                                    <span>{{ $option->options }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="text-center mt-6">
                    @if ($questions->currentPage() < $questions->lastPage())
                        <!-- Go to next page (NO form submit here) -->
                        <a href="{{ $questions->nextPageUrl() }}"
                            class="px-8 py-3 bg-blue-600 text-white text-lg font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                            Next
                        </a>
                    @else
                        <!-- Last page = submit -->
                        <button type="submit"
                            class="px-8 py-3 bg-green-600 text-white text-lg font-semibold rounded-lg shadow hover:bg-green-700 transition">
                            Finish Quiz
                        </button>
                    @endif
                </div>
            </form>

        </div>




        <script>
            document.addEventListener("DOMContentLoaded", function() {
                //    let timeLeft = 5; // 1 minute timer

                // show timer on screen
                const timerDisplay = document.createElement("div");
                timerDisplay.className = "fixed top-4 right-4 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg";
                document.body.appendChild(timerDisplay);

                const countdown = setInterval(() => {
                    timerDisplay.textContent = "Time Left: " + timeLeft + "s";
                    timeLeft--;

                    if (timeLeft < 0) {
                        clearInterval(countdown);
                        let quizForm = document.querySelector(".form");

                        if (quizForm) {
                            quizForm.submit();
                        } else {
                            alert("❌ Quiz form not found");
                        }


                        let nextPageLink = document.querySelector(".next-page");

                        if (!nextPageLink) {
                            nextPageLink = Array.from(document.querySelectorAll(".pagination a"))
                                .find(a => a.textContent.trim().toLowerCase() === "next");
                        }

                        if (nextPageLink) {
                            window.location.href = nextPageLink.href;
                        } else {
                            window.location.href = "{{ route('student.index') }}";
                        }
                    }
                }, 1000);
            });
        </script>


    </body>

    </html>
