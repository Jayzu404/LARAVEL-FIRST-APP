<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
  <header class="z-0">
    <nav class=" flex justify-around items-center text-l bg-white fixed top-0 left-0 right-0 shadow-md py-5 px-13 max-[300px]:px-5 max-[470px]:justify-between">
      <h1 class="text-xl font-bold text-zinc-600 max-[800px]:text-lg max-[500px]:text-sm">Player Management</h1>

      <ul class="main-nav flex items-center gap-11 ">
        <li class="max-[800px]:hidden"><a href="/">Home</a></li>
        <li class="max-[800px]:hidden"><a href="{{ route('players.index') }}">Players</a></li>
        <li class="max-[800px]:hidden"><a href="{{ route('player.create') }}">Add PLayer</a></li>
        <li class="menu hidden cursor-pointer max-[800px]:block">
          <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 960 960" fill="currentColor">
            <path d="M120 720v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/>
          </svg>
        </li>
      </ul>

      <ul class="sidebar text-xs text-white translate-x-full transition-transform duration-300 flex flex-col bg-zinc-900 shadow-sm fixed top-0 bottom-0 max-[460px]:w-full w-60 right-0 justify-start items-start p-8 gap-5 z-10">
        <li class="close-menu cursor-pointer w-full">
          <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 960 960" fill="currentColor">
            <path d="m480 544-224 224-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/>
          </svg>
        </li>
        <li class=""><a href="/">Home</a></li>
        <li class=""><a href="{{ route('players.index') }}">Players</a></li>
        <li class=""><a href="{{ route('player.create') }}">Add PLayer</a></li>
      </ul>
    </nav>  
  </header>

  <main class="h-full">
    {{ $slot }}
  </main>
</body>
</html>