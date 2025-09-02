<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quiz Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="{{ asset('css/output.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/input.css') }}" rel="stylesheet" />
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
    <style>
        .nav-link {
            color: #d1b280;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background-color: #4d4538;
            color: white;
        }

        .nav-link.active {
            background-color: #4d4538;
            color: white;
        }

        .nav-link.active:before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #d1b280;
        }

        .dropdown-content {
            display: none;
            transition: all 0.3s ease;
        }

        .dropdown:hover .dropdown-content {
            display: block;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="flex h-screen bg-gray-50 font-sans">
    <!-- Elegant Sidebar -->
    <aside class="bg-quiz-brown w-65 h-[89.3vh] fixed top-0 left-0 flex flex-col shadow-sidebar overflow-y-auto">
        <!-- Logo Section -->
        <div class="px-6 mb-8 flex items-center space-x-3 border-b border-quiz-light pb-6 mx-4 my-6">
            <div class="p-2 bg-quiz-accent rounded-lg">
                <i class="fas fa-question-circle text-quiz-brown text-xl"></i>
            </div>
            <h1 class="text-xl font-bold text-quiz-accent">
                Quiz<span class="text-white">Master</span>
            </h1>
        </div>

        <!-- Navigation -->
        <nav class="space-y-1 px-4 flex-1">
            <a href="#" class="nav-link active flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-tachometer-alt mr-3 text-lg"></i>
                <span>Dashboard</span>
                <span class="ml-auto bg-quiz-accent text-quiz-brown text-xs font-bold px-2 py-1 rounded-full">3</span>
            </a>

            <a href="{{ route('quiz.create') }}" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-plus mr-3 text-lg"></i>
                <span>Add Quiz</span>
            </a>

            <a href="{{ route('question.index') }}" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-question mr-3 text-lg"></i>
                <span>Questions</span>
            </a>

            <a href="{{ route('users.index') }}" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-users mr-3 text-lg"></i>
                <span>Users Management</span>
            </a>

            <a href="{{ route('quiz.index') }}" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-clipboard-question mr-3 text-lg"></i>
                <span>View Quizzes</span>
            </a>

            <a href="{{ route('questions') }}" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fa-solid fa-clipboard-question mr-3 text-lg"></i>
                <span>View Questions</span>
            </a>

            <!-- Categories Dropdown -->
            <div class="dropdown relative">
                <button class="nav-link flex items-center justify-between w-full px-4 py-3 rounded-lg mx-2">
                    <div class="flex items-center">
                        <i class="fas fa-layer-group mr-3 text-lg"></i>
                        <span>Categories</span>
                    </div>
                    <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                </button>
                <div class="dropdown-content ml-10 mt-1 bg-quiz-light rounded-lg py-2 space-y-1">
                    <a href="#"
                        class="block px-4 py-2 text-sm text-quiz-accent hover:bg-quiz-lighter hover:text-white">Programming</a>
                    <a href="#"
                        class="block px-4 py-2 text-sm text-quiz-accent hover:bg-quiz-lighter hover:text-white">Science</a>
                    <a href="#"
                        class="block px-4 py-2 text-sm text-quiz-accent hover:bg-quiz-lighter hover:text-white">History</a>
                    <a href="#"
                        class="block px-4 py-2 text-sm text-quiz-accent hover:bg-quiz-lighter hover:text-white">
                        <i class="fas fa-plus mr-1"></i> Add New
                    </a>
                </div>
            </div>

            <a href="#" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-users mr-3 text-lg"></i>
                <span>Users</span>
                <span class="ml-auto bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">New</span>
            </a>

            <a href="#" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-chart-pie mr-3 text-lg"></i>
                <span>Analytics</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mx-2">
                @csrf
                <button class="w-full nav-link flex items-center px-4 py-3 rounded-lg">
                    <i class="fa-solid fa-arrow-right-from-bracket mr-3"></i> Logout
                </button>
            </form>

            <a href="#" class="nav-link flex items-center px-4 py-3 rounded-lg mx-2">
                <i class="fas fa-cog mr-3 text-lg"></i>
                <span>Settings</span>
            </a>
        </nav>
        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-quiz-light mt-4 bottom-0 bg-quiz-brown w-[18.5vw] fixed">
            <div class="flex items-center space-x-3">
                <img class="h-9 w-9 rounded-full object-cover border-2 border-quiz-accent"
                    src="https://randomuser.me/api/portraits/men/1.jpg" alt="User" />
                <div>
                    <p class="text-sm font-medium text-white">{{ Auth()->user()->name }}</p>
                    <p class="text-xs text-quiz-accent">{{ Auth()->user()->email }}</p>
                </div>
            </div>
        </div>

    </aside>


    <!-- Main Content (unchanged from previous version) -->
    <div class="flex-1 mt-[20px] p-[10px] ml-[270px]">
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow text-black border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-2 rounded-full mr-3">
                        <i class="fas fa-question text-blue-500"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Questions</p>
                        <p class="font-bold">1,024</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded shadow text-black border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="bg-green-100 p-2 rounded-full mr-3">
                        <i class="fas fa-users text-green-500"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Active Users</p>
                        <p class="font-bold">356</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-4 rounded shadow text-black border-l-4 border-yellow-500">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-2 rounded-full mr-3">
                        <i class="fas fa-check-circle text-yellow-500"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Completed Quizzes</p>
                        <p class="font-bold">128</p>
                    </div>
                </div>
            </div>
        </div>

        <main class="p-6">
            <!-- Recent Activity -->
            <div class="bg-white p-4 rounded shadow text-black">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-medium">Recent Quizzes</h3>
                    <button class="text-sm text-quiz-brown hover:text-quiz-light">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </button>
                </div>
                <div class="space-y-3">
                    <div
                        class="flex items-center justify-between p-3 hover:bg-quiz-brown hover:text-white rounded transition cursor-pointer">
                        <div>
                            <p class="font-medium">JavaScript Basics</p>
                            <p class="text-sm">25 participants • 15 questions</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="bg-green-100 text-green-800 px-2 py-1 text-xs rounded">Active</span>
                            <i class="fas fa-ellipsis-v text-gray-400 hover:text-white"></i>
                        </div>
                    </div>
                    <div
                        class="flex items-center justify-between p-3 hover:bg-quiz-brown hover:text-white rounded transition cursor-pointer">
                        <div>
                            <p class="font-medium">HTML/CSS Test</p>
                            <p class="text-sm">42 participants • 20 questions</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 text-xs rounded">Completed</span>
                            <i class="fas fa-ellipsis-v text-gray-400 hover:text-white"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <button
                    class="bg-quiz-brown text-white p-4 rounded shadow hover:bg-quiz-light transition flex items-center justify-center">
                    <i class="fas fa-plus mr-2"></i>
                    Create New Quiz
                </button>
                <button
                    class="bg-white border border-quiz-brown text-black p-4 rounded shadow hover:bg-quiz-brown hover:text-white transition flex items-center justify-center">
                    <i class="fas fa-question mr-2"></i>
                    Add Questions
                </button>
            </div>
        </main>
    </div>
</body>

</html>
