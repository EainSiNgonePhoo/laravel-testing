<x-layout>

    <div class=" ">
        <div class="mt-6 text-black  mx-2">
            <h2>Your ideas</h2>
            {{ $idea->description }}
        </div>
        <div class="mt-2 flex items-center  gap-x-6  mx-2">
            <a href="/ideas/{{ $idea->id }}/edit" type="submit"
                class="rounded-md px-3 mb-3 py-2 text-sm font-semibold text-white bg-blue-400">Edit</a>
                
            </div>
    </div>
</x-layout>
