@extends('layouts.users')
@section('page-title', 'View Questions')

@section('content')
  <x-success></x-success>
  <x-err></x-err>
    <div class="center flex items-center justify-center w-screen mt-6">
        <div class="container">
            <table class="table-auto w-full border-collapse border border-gray-300 p-4">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4 w-[60px]">ID</th>
                        <th class="p-4 w-[320px]">User Name</th>
                        <th class="p-4 w-[320px]">Role</th>
                        <th class="p-4 w-[320px]">Class</th>
                        <th class="p-4 w-[320px]">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b border-gray-300">
                          <td class="p-4 text-center">{{ $user->id }}</td>
                          <td class="p-4 text-center">{{ $user->name }}</td>
                          <td class="p-4 text-center">{{ $user->role }}</td>
                          <td class="p-4 text-center">{{ $user->class }}</td>
                          <td class="p-4 text-center">
                            @if ($user->name === Auth::user()->name)

                              <p class="font-bold">Yours Account</p>

                            @else
                              <a href="{{ route('users.show', $user) }}" class="bg-blue-600 p-2 rounded"><i
                                      class="fa-solid fa-eye text-white"></i></a>
                              <a href="{{ route('users.edit', $user->id) }}" class="bg-blue-600 p-2 rounded"><i
                                      class="fa-solid fa-pen-to-square text-white"></i></a>

                              <form action="{{ route('users.destroy', $user->id) }}" class="inline" method="POST">
                                @csrf
                                @method('DELETE')
                                <a href="" class="bg-red-700 p-2 rounded"><i
                                        class="fa-solid fa-trash-can text-white"></i></a>
                              </form>
                              
                            @endif
                          </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>

@endsection
