<div class="navbar bg-quiz-brown text-white shadow-md mt-0">
    <div class="flex items-center justify-between p-4  w-screen text-white">
        <h1 class="text-xl font-bold"><a href="{{ route('admin.index') }}">Quiz Master</a></h1>
        <div class="flex space-x-4 p-1">
            <a href="{{ route('admin.index') }}" class="hover:underline">Home</a>
            <a href="#" class="hover:underline">Profile</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="hover:underline">Logout</button>
            </form>
        </div>
    </div>
</div>
