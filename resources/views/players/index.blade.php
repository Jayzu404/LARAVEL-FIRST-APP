
<x-layout>
  <h1 class="fixed top-12 left-1/2 -translate-x-1/2 mt-8 text-2xl font-semibold">Players</h1>
  @if (session('success'))
    <div 
        id="toast"
        class="p-3 mb-3 bg-[oklch(92%_0.09_140)] text-[oklch(33%_0.02_250)] border border-[oklch(75%_0.07_140)] 
              rounded-lg fixed bottom-5 right-[-250px] transition-all duration-500 ease-out shadow-lg"
    >
        {{ session('success') }}
    </div>


      <script>
          // Slide in
          setTimeout(() => {
              document.getElementById('toast').style.right = '20px';
          }, 100); // small delay for smooth animation

          // Auto-hide (slide out)
          setTimeout(() => {
              document.getElementById('toast').style.right = '-250px';
          }, 3000);
      </script>
  @endif

  <ul class="space-y-2 flex flex-col justify-between bg-transparent py-10 mt-7 min-w-sm max-w-3xl m-auto w-full mx-auto">
    @foreach($players as $player)
      <li class="w-full flex justify-between items-center px-10"><div class="ign inline-block mr-10">{{$player["ign"]}} </div><a href="{{ route('player.show', $player['id']) }}" class="btn">View</a></li>
    @endforeach
  </ul>

  <div class="min-w-sm max-w-3xl m-auto mt-5 px-5">
    {{ $players->links() }}
  </div>

</x-layout>