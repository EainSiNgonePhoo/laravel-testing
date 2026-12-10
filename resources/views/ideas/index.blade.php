<x-layout>
    <div class="mx-auto max-w-[1500px] w-100">

        @if ($ideas->count())
            <div class="mt-6 text-black ">
                <h2>Your ideas</h2>
                <ul class="mt-6">
                    @foreach ($ideas as $idea)
                        <a href="/ideas/{{ $idea->id }}/" class="text-black">
                            {{ $idea->description }} <br>
                        </a>
                    @endforeach
                </ul>
            </div>
            @else
            <p>NO Idea yet. <a href="/ideas/create" class="underline">Create a new one</a></p>
        @endif

    </div>


</x-layout>
