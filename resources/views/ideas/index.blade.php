<x-layout>
    <div class="mx-auto max-w-[1500px] w-100">

        @if ($ideas->count())
            <div class="mt-6 text-blue ">
                <h2>Your ideas</h2>
                <ul class="mt-6 grid grid-cols-2 gap-x-6 gap-y-4 ">
                    @foreach ($ideas as $idea)
                        <x-idea-card href="/ideas/{{ $idea->id }}">

                            {{ $idea->description }}
                        </x-idea-card>
                    @endforeach
                </ul>
            </div>
        @else
            <p>NO Idea yet.</p>
        @endif

        <p class="mt-6"> <a href="/ideas/create" class="underline">Create a new one</a>
        </p>
    </div>


</x-layout>