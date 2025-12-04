<x-layout>
  <x-card>
    <h1 class="mb-2 font-semibold text-2xl text-start text-zinc-700">Player Details</h1>

    <div class="id">
      <p class="detail-label">ID:</p> {{ $player->id }}
    </div>

    <div class="p-id">
      <p class="detail-label">Player ID: </p> {{ $player->player_id }}
    </div>

    <div class="ign">
      <p class="detail-label">IGN:</p> {{ $player->ign }}
    </div>

    <div class="level">
      <p class="detail-label">Level:</p> {{ $player->level }}
    </div>

    <div class="location">
      <p class="detail-label">Location:</p> {{ $player->dojo->location }}
    </div>

    <div class="current-rank">
      <p class="detail-label">Current Rank:</p> {{ $player->current_rank }}
    </div>

    <div class="highest-rank">
      <p class="detail-label">Highest Rank:</p> {{ $player->highest_rank }}
    </div>

    <form action="{{ route('player.destroy', $player->id) }}" method="POST">
      @csrf
      @method('DELETE')
      <button type="submit" class="bg-red-400 text-sm text-white px-2 py-1 rounded-xs mt-2 cursor-pointer">Delete</button>
    </form>
  </x-card>
</x-layout>