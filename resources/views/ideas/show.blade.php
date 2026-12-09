<x-layout>

    {{-- @if (count($tasks))
        <p>Yes, we have some tasks. How many? <?= count($tasks) ?> tasks, in fact! </p>
    @endif --}}


    {{-- @forelse ($tasks as $task )
    <li>{{ $task}}</li>
    @empty
    <p>There are no active tasks.</p>
        
    @endforelse --}}

    {{-- @unless (count($tasks))
    <p>There are no active tasks.</p>
        
    @endunless --}}

    {{-- @can('edit', $post)
    <a href="/posts/1/edit">Edit</a>
    @endcan --}}



    {{-- <form action="">
        <div class="col-span-full">
            <label for="about" class="block text-sm/6 font-medium text-white">About</label>
            <div>
                <textarea rows="5" id="about" name="about" class="block w-full rounded-md bg-white/5 px-3 border"></textarea>
            </div>
            <p class="mt-3 text-sm/2 text-gray-400">Write a few sentences about yourself.</p>

        </div>
    </form> --}}
    @if ($ideas->count())
        <div class="mt-6 text-black border">
            <h2>Your ideas</h2>
            {{ $ideas->description }}
        </div>
    @endif

</x-layout>
