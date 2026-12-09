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


    <div class="mx-auto max-w-[1500px] w-100">
        <form action="/ideas" class="" method="POST">
            @csrf
            <div class="mx-auto ">
                <label for="idea">New Idea</label>
                <div>
                    <textarea name="idea" id="idea" cols="30" rows="10" class="border w-full required"></textarea>
                </div>
                <p class="mt-3 text-sm text-amber-950">Have an idea you want to save for later?</p>
            </div>
            <div class="flex justify-end">
                <div class="mt-2 mx-3 flex items-center  gap-x-6">
                    <button type="reset"
                        class="rounded-md px-3 py-2 text-sm font-semibold text-white bg-gray-200">cancle</button>
                </div>
                <div class="mt-2 flex items-center  gap-x-6">
                    <button type="submit"
                        class="rounded-md px-3 py-2 text-sm font-semibold text-white bg-blue-400">Save</button>
                </div>
            </div>
        </form>

        @if ($ideas->count())
            <div class="mt-6 text-black border">
                <h2>Your ideas</h2>
                <ul class="mt-6">
                    @foreach ($ideas as $idea)
                        <li class="text-black">
                            {{ $idea->description }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>


</x-layout>
