<x-layout>
  <form action="{{ route('players.create') }}" class="mt-5 flex flex-col rounded-md p-7 min-w-xm max-w-xl w-full mx-auto" method="POST">
      @csrf

      <h1 class="text-xl text-zinc-600 font-bold mb-5">Add Player</h1>
    
      <div class="form-group">
        <label for="player-id">ID</label>
        <input type="text" name="player_id" value="{{ old('player_id') }}" id="player-id">
        @error('player_id')
          <p class="text-center text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="ign">Ign</label>
        <input type="text" name="ign" value="{{ old('ign') }}" id="ign">
        @error('ign')
          <p class="text-center text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="level">Level</label>
        <input type="number" name="level" value="{{ old('level') }}" id="level" min="1" max="1000">
        @error('level')
          <p class="text-center text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="dojo">Location</label>
        <select class="w-full bg-white h-10 rounded-[3px] text-zinc-600 px-2" type="select" name="dojo_id" id="dojo">
          <option disabled selected>Select location</option>
          @foreach($dojos as $dojo)
            <option value="{{ $dojo['id'] }}" {{ $dojo->id == old('dojo_id') ? 'selected' : '' }}>{{ $dojo['location'] }}</option>
          @endforeach
        </select>
        @error('dojo_id')
          <p class="text-center text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="current-rank">Current Rank</label>
        <input type="text" name="current_rank" value="{{ old('current_rank') }}" id="current-rank">
        @error('current_rank')
          <p class="text-center text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="highest-rank">Highest Rank</label>
        <input type="text" name="highest_rank" value="{{ old('highest_rank') }}" id="highest-rank">
        @error('highest_rank')
          <p class="text-center text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="btn mt-3 self-start w-30 max-[400px]:w-full">
        Add player
      </button>
  </form>
</x-layout>