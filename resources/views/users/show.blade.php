@extends('layouts.app')
<nav class="flex items-center justify-end gap-4">
  <a
                            href="{{ url('/home') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Dashboard
                        </a>
     <a
                            href="{{ url('/users') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Users
                        </a>
                        </nav>
 @section('content')     
{{ $user->name }}
{{ $user->email }}
{{ $user->role }}
@endsection
